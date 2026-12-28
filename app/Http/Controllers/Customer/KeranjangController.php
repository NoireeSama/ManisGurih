<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Services\Order\CartService;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index()
    {
        $lines = $this->cart->lines();
        $total = $this->cart->total();
        $bisaCheckout = $lines->isNotEmpty() && $this->cart->semuaTersedia();

        return view('customer.keranjang', compact('lines', 'total', 'bisaCheckout'));
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:' . CartService::MAX_QTY],
        ], [
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $produk = Produk::whereKey($data['id_produk'])->aktif()->firstOrFail();

        if ($produk->isReady() && $produk->stok_ready < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $this->cart->add($produk, (int) $data['jumlah']);

        if ($request->boolean('beli_langsung')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', "{$produk->nama_produk} ditambahkan ke keranjang.");
    }

    public function ubah(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:0', 'max:' . CartService::MAX_QTY],
        ]);

        $this->cart->update($produk, (int) $data['jumlah']);

        return redirect()->route('keranjang.index')->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $this->cart->remove($produk);

        return redirect()->route('keranjang.index')
                         ->with('success', "{$produk->nama_produk} dihapus dari keranjang.");
    }
}
