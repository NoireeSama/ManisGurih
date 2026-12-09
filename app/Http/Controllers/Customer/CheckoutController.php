<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PeriodePo;
use App\Services\Order\CartService;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orders,
    ) {
    }

    public function index()
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda masih kosong.');
        }
        if (! $this->cart->semuaTersedia()) {
            return redirect()->route('keranjang.index')->with('error', 'Beberapa produk di keranjang tidak tersedia atau melebihi stok.');
        }

        $adaPo = $this->cart->adaPreOrder();
        $periodeAktif = $adaPo ? PeriodePo::aktif()->orderBy('tanggal_tutup')->first() : null;
        $minTanggalAmbil = ($periodeAktif ? $periodeAktif->tanggal_tutup : now())->toDateString();
        $total = $this->cart->total();

        return view('customer.checkout', compact('lines', 'total', 'adaPo', 'periodeAktif', 'minTanggalAmbil'));
    }

    public function store(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $data = $request->validate([
            'tanggal_ambil' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'tanggal_ambil.required' => 'Tanggal pengambilan wajib dipilih.',
            'tanggal_ambil.date' => 'Format tanggal pengambilan tidak valid.',
        ]);

        $pesanan = $this->orders->buat($request->user(), $this->cart->raw(), $data);
        $this->cart->clear();

        return redirect()->route('pembayaran.show', $pesanan->kode_pesanan)
            ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dibuat. Silakan selesaikan pembayaran.");
    }
}
