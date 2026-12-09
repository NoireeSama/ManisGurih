<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\PeriodePo;
use App\Models\Produk;

class LandingController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount(['produk' => fn ($q) => $q->aktif()])->get();
        $readyProduk = Produk::with('kategori')->aktif()->ready()->where('stok_ready', '>', 0)->latest('id_produk')->take(4)->get();
        $poProduk = Produk::with('kategori')->aktif()->preOrder()->latest('id_produk')->take(4)->get();
        $periodeAktif = PeriodePo::aktif()->orderBy('tanggal_tutup')->first();

        return view('customer.landing', compact('kategori', 'readyProduk', 'poProduk', 'periodeAktif'));
    }
}
