<?php

namespace App\Services\Order;

use App\Models\DetailPesanan;
use App\Models\PeriodePo;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatus;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\Inventory\InventoryService;
use App\Services\Notification\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private InventoryService $inventory,
        private NotificationService $notif,
    ) {
    }

    public function buat(User $user, array $items, array $data): Pesanan
    {
        if (empty($items)) {
            throw ValidationException::withMessages(['keranjang' => 'Keranjang masih kosong.']);
        }

        return DB::transaction(function () use ($user, $items, $data) {
            ksort($items);
            $produkList = Produk::whereIn('id_produk', array_keys($items))
                ->orderBy('id_produk')->lockForUpdate()->get()->keyBy('id_produk');

            $total = 0.0;
            $baris = [];
            $adaPo = false;

            foreach ($items as $id => $jumlah) {
                $jumlah = (int) $jumlah;
                $produk = $produkList->get($id);

                if (! $produk || ! $produk->aktif || $jumlah < 1) {
                    throw ValidationException::withMessages(['keranjang' => 'Ada produk yang tidak tersedia lagi.']);
                }
                if ($produk->isReady() && $produk->stok_ready < $jumlah) {
                    throw ValidationException::withMessages([
                        'keranjang' => "Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok_ready}).",
                    ]);
                }
                $adaPo = $adaPo || $produk->isPreOrder();
                $subtotal = (float) $produk->harga * $jumlah;
                $total += $subtotal;
                $baris[] = compact('produk', 'jumlah', 'subtotal');
            }

            $periode = null;
            if ($adaPo) {
                $periode = PeriodePo::aktif()->orderBy('tanggal_tutup')->lockForUpdate()->first();
                if (! $periode) {
                    throw ValidationException::withMessages(['keranjang' => 'Saat ini tidak ada periode Pre-Order yang dibuka.']);
                }
                if ($periode->sisaKuota() <= 0) {
                    throw ValidationException::withMessages(['keranjang' => 'Kuota Pre-Order periode ini sudah penuh.']);
                }
            }

            $tanggalAmbil = Carbon::parse($data['tanggal_ambil'])->startOfDay();
            $minimal = $periode ? $periode->tanggal_tutup->copy()->startOfDay() : now()->startOfDay();
            if ($tanggalAmbil->lt($minimal)) {
                throw ValidationException::withMessages([
                    'tanggal_ambil' => $periode
                        ? 'Tanggal ambil Pre-Order minimal pada atau setelah ' . $minimal->translatedFormat('d F Y') . '.'
                        : 'Tanggal ambil tidak boleh sebelum hari ini.',
                ]);
            }

            $kode = $this->kodeUnik();
            $pesanan = Pesanan::create([
                'kode_pesanan' => $kode,
                'id_user' => $user->id,
                'id_po' => $periode?->id_po,
                'tanggal' => now()->toDateString(),
                'tanggal_ambil' => $tanggalAmbil->toDateString(),
                'total' => $total,
                'status' => Pesanan::MENUNGGU_PEMBAYARAN,
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($baris as $b) {
                $produk = $b['produk'];
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $produk->id_produk,
                    'nama_produk' => $produk->nama_produk,
                    'jenis_penjualan' => $produk->jenis_penjualan,
                    'jumlah' => $b['jumlah'],
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $b['subtotal'],
                ]);

                if ($produk->isReady()) {
                    $this->inventory->kurangiStokProduk($produk, $b['jumlah'], "Reservasi pesanan {$kode}");
                }
            }

            Transaksi::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_user' => $user->id,
                'metode_bayar' => 'midtrans',
                'jumlah_bayar' => $total,
                'status_bayar' => Transaksi::PENDING,
                'midtrans_order_id' => $kode . '-' . Str::upper(Str::random(4)),
                'kedaluwarsa_pada' => now()->addHours((int) config('midtrans.expiry_hours', 24)),
            ]);

            $this->catatStatus($pesanan, Pesanan::MENUNGGU_PEMBAYARAN, $user, 'Pesanan dibuat, menunggu pembayaran.');

            $this->notif->toUser($user, 'pesanan', 'Pesanan dibuat',
                "Pesanan {$kode} berhasil dibuat. Selesaikan pembayaran sebelum batas waktu.", $pesanan);
            $this->notif->toAdmins('pesanan', 'Pesanan baru',
                "Pesanan baru {$kode} dari {$user->name} senilai " . rupiah($total) . '.', $pesanan);

            return $pesanan->load('detail', 'transaksi');
        });
    }

    public function tandaiDibayar(Pesanan $pesanan): void
    {
        DB::transaction(function () use ($pesanan) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();
            if ($p->status !== Pesanan::MENUNGGU_PEMBAYARAN) {
                return;
            }
            $p->update(['status' => Pesanan::DIBAYAR]);
            $this->catatStatus($p, Pesanan::DIBAYAR, null, 'Pembayaran diterima (terverifikasi Midtrans).');
            $this->notif->toUser($p->id_user, 'pembayaran', 'Pembayaran diterima',
                "Pembayaran pesanan {$p->kode_pesanan} berhasil. Pesanan Anda akan segera diproses.", $p);
            $this->notif->toAdmins('pembayaran', 'Pembayaran masuk',
                "Pembayaran pesanan {$p->kode_pesanan} telah diterima.", $p);
        });
    }

    public function batalkanBelumDibayar(Pesanan $pesanan, string $statusAkhir, string $alasan, ?User $aktor = null): void
    {
        DB::transaction(function () use ($pesanan, $statusAkhir, $alasan, $aktor) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();
            if ($p->status !== Pesanan::MENUNGGU_PEMBAYARAN) {
                return;
            }
            $this->kembalikanStok($p);
            $p->update(['status' => $statusAkhir]);
            $this->catatStatus($p, $statusAkhir, $aktor, $alasan);
            $this->notif->toUser($p->id_user, 'pembayaran',
                $statusAkhir === Pesanan::KEDALUWARSA ? 'Pembayaran kedaluwarsa' : 'Pembayaran gagal / dibatalkan',
                "Pesanan {$p->kode_pesanan}: {$alasan}", $p);
        });
    }

    public function ubahStatus(Pesanan $pesanan, string $statusBaru, User $admin, ?string $keterangan = null): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $statusBaru, $admin, $keterangan) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();

            if (! in_array($statusBaru, $p->transisiTersedia(), true)) {
                throw ValidationException::withMessages([
                    'status' => "Perubahan status dari \"{$p->status_label}\" ke \"" . (Pesanan::LABEL[$statusBaru] ?? $statusBaru) . '" tidak diizinkan.',
                ]);
            }

            if ($statusBaru === Pesanan::DIBATALKAN) {
                $this->kembalikanStok($p);
            }

            $p->update(['status' => $statusBaru]);
            $this->catatStatus($p, $statusBaru, $admin, $keterangan ?: 'Status diperbarui oleh admin.');

            [$tipe, $judul, $pesan] = match ($statusBaru) {
                Pesanan::DIPROSES => ['produksi', 'Pesanan diproses', "Pesanan {$p->kode_pesanan} sedang diproses/diproduksi."],
                Pesanan::SIAP_DIAMBIL => ['siap_diambil', 'Pesanan siap diambil', "Pesanan {$p->kode_pesanan} sudah siap diambil pada " . $p->tanggal_ambil->translatedFormat('d F Y') . '.'],
                Pesanan::SELESAI => ['pesanan', 'Pesanan selesai', "Pesanan {$p->kode_pesanan} telah selesai. Terima kasih!"],
                Pesanan::DIBATALKAN => ['pesanan', 'Pesanan dibatalkan', "Pesanan {$p->kode_pesanan} dibatalkan oleh toko."],
                default => ['pesanan', 'Status pesanan diperbarui', "Status pesanan {$p->kode_pesanan}: " . Pesanan::LABEL[$statusBaru]],
            };
            $this->notif->toUser($p->id_user, $tipe, $judul, $pesan, $p);

            return $p->fresh();
        });
    }

    private function kembalikanStok(Pesanan $p): void
    {
        if ($p->stok_dikembalikan) {
            return;
        }
        $detail = $p->detail()->where('jenis_penjualan', Produk::READY)->get();
        foreach ($detail as $d) {
            $produk = Produk::whereKey($d->id_produk)->lockForUpdate()->first();
            if ($produk) {
                $this->inventory->kembalikanStokProduk($produk, $d->jumlah, "Pengembalian stok pesanan {$p->kode_pesanan}");
            }
        }
        $p->update(['stok_dikembalikan' => true]);
    }

    public function catatStatus(Pesanan $p, string $status, ?User $aktor, ?string $keterangan): void
    {
        RiwayatStatus::create([
            'id_pesanan' => $p->id_pesanan,
            'id_user' => $aktor?->id,
            'status' => $status,
            'keterangan' => $keterangan,
            'waktu' => now(),
        ]);
    }

    private function kodeUnik(): string
    {
        do {
            $kode = 'MG-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
