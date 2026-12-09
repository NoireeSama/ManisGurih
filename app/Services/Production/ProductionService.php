<?php

namespace App\Services\Production;

use App\Models\DetailPesanan;
use App\Models\PenggunaanBahan;
use App\Models\Pesanan;
use App\Models\Produksi;
use App\Services\Inventory\InventoryService;
use App\Services\Notification\NotificationService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionService
{
    public const STATUS_LAYAK = [Pesanan::DIBAYAR, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL, Pesanan::SELESAI];

    public function __construct(
        private InventoryService $inventory,
        private NotificationService $notif,
    ) {
    }

    public function produkYangDiproduksi(Produksi $produksi): Collection
    {
        if (! $produksi->id_po) {
            return collect();
        }

        return DetailPesanan::query()
            ->select('id_produk', DB::raw('SUM(jumlah) as total'))
            ->where('jenis_penjualan', 'po')
            ->whereHas('pesanan', fn ($q) => $q->where('id_po', $produksi->id_po)->whereIn('status', self::STATUS_LAYAK))
            ->groupBy('id_produk')
            ->with('produk.resep.detail.bahan')
            ->get()
            ->map(fn ($r) => ['produk' => $r->produk, 'jumlah' => (int) $r->total]);
    }

    public function hitungKebutuhan(Produksi $produksi): Collection
    {
        $kebutuhan = [];

        foreach ($this->produkYangDiproduksi($produksi) as $row) {
            $resep = $row['produk']?->resep;
            if (! $resep || $resep->hasil_per_resep < 1) {
                continue;
            }
            $batch = (int) ceil($row['jumlah'] / $resep->hasil_per_resep);
            foreach ($resep->detail as $d) {
                $id = $d->id_bahan;
                $kebutuhan[$id] ??= ['bahan' => $d->bahan, 'dibutuhkan' => 0.0];
                $kebutuhan[$id]['dibutuhkan'] += $batch * (float) $d->jumlah;
            }
        }

        $stok = \App\Models\StokBahan::whereIn('id_bahan', array_keys($kebutuhan))->get()->keyBy('id_bahan');

        return collect($kebutuhan)->map(function ($k, $id) use ($stok) {
            $tersedia = (float) ($stok->get($id)?->stok_tersedia ?? 0);
            $kurang = max(0, round($k['dibutuhkan'] - $tersedia, 2));

            return [
                'bahan' => $k['bahan'],
                'dibutuhkan' => round($k['dibutuhkan'], 2),
                'tersedia' => $tersedia,
                'kurang' => $kurang,
                'cukup' => $kurang <= 0,
            ];
        })->values();
    }

    public function mulai(Produksi $produksi): Produksi
    {
        return DB::transaction(function () use ($produksi) {
            $p = Produksi::whereKey($produksi->id_produksi)->lockForUpdate()->firstOrFail();

            if ($p->status_produksi !== Produksi::RENCANA) {
                return $p;
            }

            $kebutuhan = $this->hitungKebutuhan($p);
            if ($kebutuhan->isEmpty()) {
                throw ValidationException::withMessages(['produksi' => 'Tidak ada pesanan Pre-Order terbayar atau resep belum diatur untuk periode ini.']);
            }
            $kurang = $kebutuhan->where('cukup', false);
            if ($kurang->isNotEmpty()) {
                $daftar = $kurang->map(fn ($k) => $k['bahan']->nama_bahan . ' (kurang ' . $k['kurang'] . ' ' . $k['bahan']->satuan_default . ')')->implode(', ');
                throw ValidationException::withMessages(['produksi' => "Stok bahan tidak mencukupi: {$daftar}. Lakukan pembelian bahan terlebih dahulu."]);
            }

            if (! $p->bahan_terpotong) {
                foreach ($kebutuhan as $k) {
                    $this->inventory->ubahStokBahan($k['bahan']->id_bahan, -$k['dibutuhkan'], "Produksi #{$p->id_produksi}");
                    PenggunaanBahan::create([
                        'id_produksi' => $p->id_produksi,
                        'id_bahan' => $k['bahan']->id_bahan,
                        'jumlah_dipakai' => $k['dibutuhkan'],
                        'waktu' => now(),
                    ]);
                }
                $p->bahan_terpotong = true;
            }

            $p->status_produksi = Produksi::BERJALAN;
            $p->save();

            $this->ubahPesananDiPo($p, Pesanan::DIBAYAR, Pesanan::DIPROSES);

            return $p;
        });
    }

    public function selesai(Produksi $produksi): Produksi
    {
        return DB::transaction(function () use ($produksi) {
            $p = Produksi::whereKey($produksi->id_produksi)->lockForUpdate()->firstOrFail();
            if ($p->status_produksi !== Produksi::BERJALAN) {
                return $p;
            }
            $p->update(['status_produksi' => Produksi::SELESAI]);
            $this->ubahPesananDiPo($p, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL);

            return $p;
        });
    }

    private function ubahPesananDiPo(Produksi $p, string $dari, string $ke): void
    {
        if (! $p->id_po) {
            return;
        }
        $orders = app(\App\Services\Order\OrderService::class);
        $admin = auth()->user();

        Pesanan::where('id_po', $p->id_po)->where('status', $dari)->get()->each(function (Pesanan $pesanan) use ($orders, $ke, $admin, $p) {
            if ($admin) {
                $orders->ubahStatus($pesanan, $ke, $admin, "Produksi #{$p->id_produksi} " . ($ke === Pesanan::DIPROSES ? 'dimulai.' : 'selesai.'));
            }
        });
    }
}
