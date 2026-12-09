<?php

namespace App\Services\Inventory;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\StokBahan;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class InventoryService
{
    public function __construct(private NotificationService $notif)
    {
    }

    private function lockedStok(int $idBahan): StokBahan
    {
        StokBahan::firstOrCreate(
            ['id_bahan' => $idBahan],
            ['stok_tersedia' => 0, 'stok_minimum' => 0, 'tanggal_update' => now()->toDateString()]
        );

        return StokBahan::where('id_bahan', $idBahan)->lockForUpdate()->firstOrFail();
    }

    public function ubahStokBahan(int $idBahan, float $delta, string $keterangan): StokBahan
    {
        if (abs($delta) < 0.00001) {
            throw new InvalidArgumentException('Perubahan stok tidak boleh nol.');
        }

        return DB::transaction(function () use ($idBahan, $delta, $keterangan) {
            $stok = $this->lockedStok($idBahan);
            $baru = round((float) $stok->stok_tersedia + $delta, 2);

            if ($baru < 0) {
                throw new RuntimeException('Stok bahan tidak mencukupi.');
            }

            $stok->update(['stok_tersedia' => $baru, 'tanggal_update' => now()->toDateString()]);

            RiwayatStok::create([
                'id_bahan' => $idBahan,
                'jenis_perubahan' => $delta > 0 ? RiwayatStok::MASUK : RiwayatStok::KELUAR,
                'jumlah' => abs($delta),
                'keterangan' => $keterangan,
                'waktu' => now(),
            ]);

            $this->cekStokMinimum($stok->fresh());

            return $stok->fresh();
        });
    }

    public function setStokBahan(int $idBahan, float $nilaiBaru, string $keterangan): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $nilaiBaru, $keterangan) {
            $stok = $this->lockedStok($idBahan);
            $delta = round($nilaiBaru - (float) $stok->stok_tersedia, 2);

            if ($nilaiBaru < 0) {
                throw new InvalidArgumentException('Stok tidak boleh negatif.');
            }
            if ($delta == 0.0) {
                return $stok;
            }

            return $this->ubahStokBahan($idBahan, $delta, $keterangan);
        });
    }

    public function kurangiStokProduk(Produk $produk, int $jumlah, string $keterangan): void
    {
        if ($produk->stok_ready < $jumlah) {
            throw new RuntimeException("Stok {$produk->nama_produk} tidak mencukupi.");
        }

        $produk->decrement('stok_ready', $jumlah);

        RiwayatStok::create([
            'id_produk' => $produk->id_produk,
            'jenis_perubahan' => RiwayatStok::KELUAR,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'waktu' => now(),
        ]);
    }

    public function kembalikanStokProduk(Produk $produk, int $jumlah, string $keterangan): void
    {
        $produk->increment('stok_ready', $jumlah);

        RiwayatStok::create([
            'id_produk' => $produk->id_produk,
            'jenis_perubahan' => RiwayatStok::MASUK,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'waktu' => now(),
        ]);
    }

    public function ubahStokProduk(int $idProduk, int $delta, string $keterangan): Produk
    {
        return DB::transaction(function () use ($idProduk, $delta, $keterangan) {
            $produk = Produk::whereKey($idProduk)->lockForUpdate()->firstOrFail();
            if ($delta > 0) {
                $this->kembalikanStokProduk($produk, $delta, $keterangan);
            } elseif ($delta < 0) {
                $this->kurangiStokProduk($produk, abs($delta), $keterangan);
            }

            return $produk->fresh();
        });
    }

    private function cekStokMinimum(StokBahan $stok): void
    {
        if ($stok->rendah) {
            $bahan = BahanBaku::find($stok->id_bahan);
            $this->notif->toAdmins(
                'stok',
                'Stok bahan menipis',
                sprintf(
                    '%s tersisa %s %s (minimum %s).',
                    $bahan?->nama_bahan,
                    angka($stok->stok_tersedia),
                    $bahan?->satuan_default,
                    angka($stok->stok_minimum)
                )
            );
        }
    }
}

