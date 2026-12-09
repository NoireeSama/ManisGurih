<?php

namespace App\Services\Midtrans;

use App\Models\Pesanan;
use App\Models\Transaksi;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'));
    }

    public function clientKey(): string
    {
        return (string) config('midtrans.client_key');
    }

    public function snapJsUrl(): string
    {
        return config('midtrans.snap_js_url.' . (config('midtrans.is_production') ? 'production' : 'sandbox'));
    }

    private function configure(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env.');
        }
        Config::$serverKey = (string) config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
    }

    public function buatSnapToken(Pesanan $pesanan, Transaksi $transaksi): string
    {
        $this->configure();

        $pesanan->loadMissing('detail', 'user');
        $items = $pesanan->detail->map(fn ($d) => [
            'id' => 'P' . $d->id_produk,
            'price' => (int) round($d->harga_satuan),
            'quantity' => (int) $d->jumlah,
            'name' => mb_substr($d->nama_produk, 0, 50),
        ])->values()->all();

        $gross = (int) round($transaksi->jumlah_bayar);

        $params = [
            'transaction_details' => [
                'order_id' => $transaksi->midtrans_order_id,
                'gross_amount' => $gross,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $pesanan->user->name,
                'email' => $pesanan->user->email,
                'phone' => $pesanan->user->phone,
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => (int) config('midtrans.expiry_hours', 24),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function signatureValid(array $payload): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '' || empty($payload['signature_key'])) {
            return false;
        }

        $expected = hash('sha512',
            ($payload['order_id'] ?? '') .
            ($payload['status_code'] ?? '') .
            ($payload['gross_amount'] ?? '') .
            $serverKey
        );

        return hash_equals($expected, (string) $payload['signature_key']);
    }

    public function ambilStatus(string $orderId): array
    {
        $this->configure();

        return json_decode(json_encode(Transaction::status($orderId)), true) ?? [];
    }

    public function petakanStatus(?string $transactionStatus, ?string $fraudStatus): string
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? Transaksi::CHALLENGE : Transaksi::PAID,
            'settlement' => Transaksi::PAID,
            'pending' => Transaksi::PENDING,
            'deny', 'failure' => Transaksi::FAILED,
            'cancel' => Transaksi::CANCELLED,
            'expire' => Transaksi::EXPIRED,
            'refund', 'chargeback' => Transaksi::REFUNDED,
            'partial_refund', 'partial_chargeback' => Transaksi::PARTIAL_REFUND,
            default => Transaksi::PENDING,
        };
    }
}

