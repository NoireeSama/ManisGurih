<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['user', 'transaksi', 'periodePo'])->latest('id_pesanan');

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('kode_pesanan', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($bayar = $request->input('status_bayar')) {
            $query->whereHas('transaksi', fn ($t) => $t->where('status_bayar', $bayar));
        }
        if ($dari = $request->input('dari')) {
            $query->whereDate('tanggal', '>=', $dari);
        }
        if ($sampai = $request->input('sampai')) {
            $query->whereDate('tanggal', '<=', $sampai);
        }

        $pesanan = $query->paginate(15)->withQueryString();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detail.produk', 'transaksi', 'riwayatStatus.user', 'periodePo']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function ubahStatus(Request $request, Pesanan $pesanan, OrderService $orders)
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $orders->ubahStatus($pesanan, $data['status'], $request->user(), $data['keterangan'] ?? null);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
