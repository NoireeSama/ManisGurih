<?php

namespace App\Services\Midtrans;

use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Services\Notification\NotificationService;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public const OK = 'ok';
    public const DUPLIKAT = 'duplikat';
    public const TIDAK_DIKENAL = 'tidak_dikenal';
    public const SIGNATURE_SALAH = 'signature_salah';
    public const JUMLAH_TIDAK_COCOK = 'jumlah_tidak_cocok';
    public const GAGAL_VERIFIKASI = 'gagal_verifikasi';

    public function __construct(
        private MidtransService $midtrans,
        private OrderService $orders,
        private NotificationService $notif,
    ) {
    }

    public function tanganiNotifikasi(array $payload): string
    {
        if (! $this->midtrans->signatureValid($payload)) {
            Log::warning('Midtrans: signature notifikasi tidak valid', ['order_id' => $payload['order_id'] ?? null]);

            return self::SIGNATURE_SALAH;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $transaksi = Transaksi::where('midtrans_order_id', $orderId)->first();
        if (! $transaksi) {
            Log::warning('Midtrans: order_id tidak dikenal', ['order_id' => $orderId]);

            return self::TIDAK_DIKENAL;
        }

        if (! $this->jumlahCocok($transaksi, $payload['gross_amount'] ?? null)) {
            Log::warning('Midtrans: gross_amount tidak cocok', ['order_id' => $orderId]);

            return self::JUMLAH_TIDAK_COCOK;
        }

        $data = $payload;
        if (config('midtrans.verify_status_via_api')) {
            try {
                $data = $this->midtrans->ambilStatus($orderId);
                if (! $this->jumlahCocok($transaksi, $data['gross_amount'] ?? null)) {
                    return self::JUMLAH_TIDAK_COCOK;
                }
            } catch (\Throwable $e) {
                Log::error('Midtrans: gagal verifikasi status via API: ' . $e->getMessage());

                return self::GAGAL_VERIFIKASI;
            }
        }

        return $this->terapkan($transaksi->id_transaksi, $data);
    }

    public function sinkronkan(Transaksi $transaksi): string
    {
        if (! $transaksi->midtrans_order_id) {
            return self::TIDAK_DIKENAL;
        }
        try {
            $data = $this->midtrans->ambilStatus($transaksi->midtrans_order_id);
        } catch (\Throwable $e) {
            Log::warning('Midtrans: sinkronisasi gagal: ' . $e->getMessage());

            return str_contains($e->getMessage(), '404') ? self::TIDAK_DIKENAL : self::GAGAL_VERIFIKASI;
        }
        if (! $this->jumlahCocok($transaksi, $data['gross_amount'] ?? null)) {
            return self::JUMLAH_TIDAK_COCOK;
        }

        return $this->terapkan($transaksi->id_transaksi, $data);
    }

    private function jumlahCocok(Transaksi $t, mixed $gross): bool
    {
        if ($gross === null || $gross === '') {
            return false;
        }

        return abs((float) $gross - (float) $t->jumlah_bayar) < 0.5;
    }

    private function terapkan(int $idTransaksi, array $data): string
    {
        $statusBaru = $this->midtrans->petakanStatus($data['transaction_status'] ?? null, $data['fraud_status'] ?? null);

        return DB::transaction(function () use ($idTransaksi, $data, $statusBaru) {
            $t = Transaksi::whereKey($idTransaksi)->lockForUpdate()->firstOrFail();
            $lama = $t->status_bayar;

            if ($lama === $statusBaru) {
                return self::DUPLIKAT;
            }

            if ($lama === Transaksi::PAID && ! in_array($statusBaru, [Transaksi::REFUNDED, Transaksi::PARTIAL_REFUND], true)) {
                return self::DUPLIKAT;
            }
            if ($lama === Transaksi::REFUNDED) {
                return self::DUPLIKAT;
            }
            if (in_array($lama, [Transaksi::FAILED, Transaksi::EXPIRED, Transaksi::CANCELLED], true) && $statusBaru !== Transaksi::PAID) {
                return self::DUPLIKAT;
            }

            $t->fill([
                'status_bayar' => $statusBaru,
                'midtrans_transaction_id' => $data['transaction_id'] ?? $t->midtrans_transaction_id,
                'payment_type' => $data['payment_type'] ?? $t->payment_type,
                'fraud_status' => $data['fraud_status'] ?? $t->fraud_status,
                'metode_bayar' => $data['payment_type'] ?? $t->metode_bayar,
                'payload_terakhir' => $this->ringkas($data),
            ]);
            if ($statusBaru === Transaksi::PAID && ! $t->tanggal_bayar) {
                $t->tanggal_bayar = now();
            }
            $t->save();

            $pesanan = Pesanan::findOrFail($t->id_pesanan);

            switch ($statusBaru) {
                case Transaksi::PAID:
                    $this->orders->tandaiDibayar($pesanan);
                    break;
                case Transaksi::FAILED:
                case Transaksi::CANCELLED:
                    $this->orders->batalkanBelumDibayar($pesanan, Pesanan::DIBATALKAN, 'Pembayaran gagal atau dibatalkan.');
                    break;
                case Transaksi::EXPIRED:
                    $this->orders->batalkanBelumDibayar($pesanan, Pesanan::KEDALUWARSA, 'Batas waktu pembayaran habis.');
                    break;
                case Transaksi::REFUNDED:
                case Transaksi::PARTIAL_REFUND:
                    $this->notif->toAdmins('pembayaran', 'Pengembalian dana Midtrans',
                        "Pembayaran pesanan {$pesanan->kode_pesanan} berstatus {$t->status_label}. Tinjau pesanan ini.", $pesanan);
                    break;
                case Transaksi::CHALLENGE:
                    $this->notif->toAdmins('pembayaran', 'Pembayaran perlu ditinjau',
                        "Pembayaran pesanan {$pesanan->kode_pesanan} ditandai challenge oleh Midtrans.", $pesanan);
                    break;
            }

            return self::OK;
        });
    }

    private function ringkas(array $data): array
    {
        return array_intersect_key($data, array_flip([
            'transaction_id', 'order_id', 'transaction_status', 'fraud_status', 'payment_type',
            'status_code', 'gross_amount', 'transaction_time', 'settlement_time', 'expiry_time',
            'va_numbers', 'bank', 'store', 'permata_va_number',
        ]));
    }

    public function kedaluwarsakanYangLewat(): int
    {
        $jumlah = 0;
        Transaksi::where('status_bayar', Transaksi::PENDING)
            ->whereNotNull('kedaluwarsa_pada')
            ->where('kedaluwarsa_pada', '<', now()->subMinutes(5))
            ->each(function (Transaksi $t) use (&$jumlah) {
                if ($this->midtrans->isConfigured()) {
                    $hasil = $this->sinkronkan($t);
                    if ($hasil === self::OK) {
                        $jumlah++;
                    }
                    if ($hasil !== self::TIDAK_DIKENAL) {
                        return;
                    }
                }
                DB::transaction(function () use ($t, &$jumlah) {
                    $locked = Transaksi::whereKey($t->id_transaksi)->lockForUpdate()->first();
                    if ($locked && $locked->status_bayar === Transaksi::PENDING) {
                        $locked->update(['status_bayar' => Transaksi::EXPIRED]);
                        $this->orders->batalkanBelumDibayar(
                            Pesanan::findOrFail($locked->id_pesanan),
                            Pesanan::KEDALUWARSA,
                            'Batas waktu pembayaran habis.'
                        );
                        $jumlah++;
                    }
                });
            });

        return $jumlah;
    }
}

