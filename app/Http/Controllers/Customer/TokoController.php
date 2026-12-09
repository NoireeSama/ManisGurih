<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\PeriodePo;
use App\Models\Produk;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->aktif();

        if ($cari = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        if ($kat = $request->input('kategori')) {
            $query->whereHas('kategori', fn ($q) => $q->where('slug', $kat));
        }

        if (in_array($request->input('jenis'), [Produk::READY, Produk::PO], true)) {
            $query->where('jenis_penjualan', $request->input('jenis'));
        }

        if ($request->filled('harga_min') && is_numeric($request->input('harga_min'))) {
            $query->where('harga', '>=', (float) $request->input('harga_min'));
        }
        if ($request->filled('harga_max') && is_numeric($request->input('harga_max'))) {
            $query->where('harga', '<=', (float) $request->input('harga_max'));
        }

        match ($request->input('urut')) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            'nama' => $query->orderBy('nama_produk'),
            default => $query->latest('id_produk'),
        };

        $produk = $query->paginate(12)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $periodeAktif = PeriodePo::aktif()->orderBy('tanggal_tutup')->first();

        return view('customer.toko', compact('produk', 'kategori', 'periodeAktif'));
    }

    public function show(Produk $produk)
    {
        abort_unless($produk->aktif, 404);
        $produk->load('kategori', 'resep');

        $periodeAktif = $produk->isPreOrder() ? PeriodePo::aktif()->orderBy('tanggal_tutup')->first() : null;
        $terkait = Produk::with('kategori')
            ->aktif()
            ->where('id_produk', '!=', $produk->id_produk)
            ->when($produk->id_kategori, fn ($q) => $q->where('id_kategori', $produk->id_kategori))
            ->take(4)
            ->get();

        return view('customer.detail', compact('produk', 'periodeAktif', 'terkait'));
    }
}
