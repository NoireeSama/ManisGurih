<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use App\Models\PenggunaanBahan;
use App\Models\Pesanan;
use App\Models\StokBahan;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $penjualan = Pesanan::with('user')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->whereIn('status', [Pesanan::DIBAYAR, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL, Pesanan::SELESAI])
            ->latest('tanggal')->get();

        $pembelian = PembelianBahan::with('supplier')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->latest('tanggal')->get();

        $penggunaan = PenggunaanBahan::with(['bahan', 'produksi'])
            ->whereBetween('waktu', ["{$dari} 00:00:00", "{$sampai} 23:59:59"])
            ->latest('waktu')->get();

        $persediaan = StokBahan::with('bahan')->get();

        $ringkasan = [
            'omzet' => (float) $penjualan->sum('total'),
            'jumlah_pesanan' => $penjualan->count(),
            'total_pembelian' => (float) $pembelian->sum('total'),
            'bahan_menipis' => $persediaan->filter->rendah->count(),
        ];

        return view('admin.laporan', compact('dari', 'sampai', 'penjualan', 'pembelian', 'penggunaan', 'persediaan', 'ringkasan'));
    }

    public function export(Request $request): StreamedResponse
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $rows = Pesanan::with('user')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->whereIn('status', [Pesanan::DIBAYAR, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL, Pesanan::SELESAI])
            ->orderBy('tanggal')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Tanggal Ambil', 'Pelanggan', 'Status', 'Total']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->kode_pesanan, $r->tanggal->toDateString(), $r->tanggal_ambil->toDateString(), $r->user?->name, $r->status_label, $r->total]);
            }
            fclose($out);
        }, "laporan-penjualan-{$dari}-sd-{$sampai}.csv");
    }
}
