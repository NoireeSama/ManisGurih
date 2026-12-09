<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodePo;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\StokBahan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPesanan = Pesanan::count();
        $totalPenjualan = Pesanan::whereIn('status', [Pesanan::DIBAYAR, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL, Pesanan::SELESAI])->sum('total');
        $menungguBayar = Transaksi::where('status_bayar', Transaksi::PENDING)->count();
        $poAktif = PeriodePo::aktif()->count();
        $produkTersedia = Produk::aktif()->count();
        $bahanMenipis = StokBahan::with('bahan')->whereColumn('stok_tersedia', '<=', 'stok_minimum')->get();
        $pesananTerbaru = Pesanan::with(['user', 'transaksi'])->latest('id_pesanan')->take(6)->get();

        // Statistik penjualan 7 hari terakhir
        $mulai = now()->subDays(6)->startOfDay();
        $harianRaw = Pesanan::select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as jumlah'))
            ->whereDate('tanggal', '>=', $mulai->toDateString())
            ->whereIn('status', [Pesanan::DIBAYAR, Pesanan::DIPROSES, Pesanan::SIAP_DIAMBIL, Pesanan::SELESAI])
            ->groupBy('tgl')
            ->get()
            ->keyBy('tgl');

        $statistikHarian = collect(range(0, 6))->map(function ($i) use ($mulai, $harianRaw) {
            $d = $mulai->copy()->addDays($i);
            $key = $d->toDateString();

            return [
                'label' => $d->translatedFormat('d M'),
                'total' => (float) ($harianRaw->get($key)?->total ?? 0),
                'jumlah' => (int) ($harianRaw->get($key)?->jumlah ?? 0),
            ];
        });

        return view('admin.dashboard', compact(
            'totalPesanan', 'totalPenjualan', 'menungguBayar', 'poAktif',
            'produkTersedia', 'bahanMenipis', 'pesananTerbaru', 'statistikHarian'
        ));
    }
}
