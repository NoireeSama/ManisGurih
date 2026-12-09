<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokBahan;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $query = BahanBaku::with('stok')->orderBy('nama_bahan');

        if ($q = trim((string) $request->input('q'))) {
            $query->where('nama_bahan', 'like', "%{$q}%");
        }
        if ($request->boolean('menipis')) {
            $query->whereHas('stok', fn ($s) => $s->whereColumn('stok_tersedia', '<=', 'stok_minimum'));
        }

        $bahan = $query->paginate(15)->withQueryString();

        return view('admin.bahan.index', compact('bahan'));
    }

    public function create()
    {
        return view('admin.bahan.form', ['bahan' => new BahanBaku()]);
    }

    public function store(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan_default' => ['required', 'in:' . implode(',', BahanBaku::SATUAN)],
            'stok_awal' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $inventory) {
            $bahan = BahanBaku::create([
                'nama_bahan' => $data['nama_bahan'],
                'satuan_default' => $data['satuan_default'],
            ]);
            StokBahan::create([
                'id_bahan' => $bahan->id_bahan,
                'stok_tersedia' => 0,
                'stok_minimum' => $data['stok_minimum'],
                'tanggal_update' => now()->toDateString(),
            ]);
            if ((float) $data['stok_awal'] > 0) {
                $inventory->ubahStokBahan($bahan->id_bahan, (float) $data['stok_awal'], 'Stok awal bahan baku');
            }
        });

        return redirect()->route('admin.bahan.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahan)
    {
        $bahan->load('stok');

        return view('admin.bahan.form', compact('bahan'));
    }

    public function update(Request $request, BahanBaku $bahan)
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan_default' => ['required', 'in:' . implode(',', BahanBaku::SATUAN)],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($bahan, $data) {
            $bahan->update([
                'nama_bahan' => $data['nama_bahan'],
                'satuan_default' => $data['satuan_default'],
            ]);
            $bahan->stok()->updateOrCreate(
                ['id_bahan' => $bahan->id_bahan],
                ['stok_minimum' => $data['stok_minimum'], 'tanggal_update' => now()->toDateString()]
            );
        });

        return redirect()->route('admin.bahan.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahan)
    {
        if ($bahan->detailResep()->exists()) {
            return back()->with('error', 'Bahan baku masih dipakai pada resep dan tidak dapat dihapus.');
        }
        $bahan->delete();

        return redirect()->route('admin.bahan.index')->with('success', 'Bahan baku berhasil dihapus.');
    }

    public function sesuaikanStok(Request $request, BahanBaku $bahan, InventoryService $inventory)
    {
        $data = $request->validate([
            'stok_baru' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $inventory->setStokBahan($bahan->id_bahan, (float) $data['stok_baru'], $data['keterangan']);

        return back()->with('success', "Stok {$bahan->nama_bahan} berhasil disesuaikan.");
    }

    public function riwayat(BahanBaku $bahan)
    {
        $riwayat = $bahan->riwayatStok()->latest('waktu')->paginate(20);

        return view('admin.bahan.riwayat', compact('bahan', 'riwayat'));
    }
}
