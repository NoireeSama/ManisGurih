<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->pesanan()->with(['detail', 'transaksi'])->latest('id_pesanan');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $pesanan = $query->paginate(10)->withQueryString();

        return view('customer.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);
        $pesanan->load(['detail.produk', 'transaksi', 'riwayatStatus.user', 'periodePo']);

        return view('customer.pesanan.show', compact('pesanan'));
    }
}
