<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodePo;
use App\Models\Produksi;
use App\Services\Production\ProductionService;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksi = Produksi::with('periodePo')->latest('id_produksi')->paginate(12);

        return view('admin.produksi.index', compact('produksi'));
    }

    public function create()
    {
        $periode = PeriodePo::orderByDesc('id_po')->get();

        return view('admin.produksi.create', compact('periode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_po' => ['required', 'integer', 'exists:periode_po,id_po'],
            'tanggal_produksi' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $produksi = Produksi::create($data + ['status_produksi' => Produksi::RENCANA]);

        return redirect()->route('admin.produksi.show', $produksi)->with('success', 'Rencana produksi berhasil dibuat.');
    }

    public function show(Produksi $produksi, ProductionService $service)
    {
        $produksi->load(['periodePo', 'penggunaan.bahan']);
        $produkList = $service->produkYangDiproduksi($produksi);
        $kebutuhan = $service->hitungKebutuhan($produksi);

        return view('admin.produksi.show', compact('produksi', 'produkList', 'kebutuhan'));
    }

    public function mulai(Produksi $produksi, ProductionService $service)
    {
        $service->mulai($produksi);

        return back()->with('success', 'Produksi dimulai dan stok bahan baku telah dipotong.');
    }

    public function selesai(Produksi $produksi, ProductionService $service)
    {
        $service->selesai($produksi);

        return back()->with('success', 'Produksi selesai. Pesanan terkait ditandai siap diambil.');
    }
}
