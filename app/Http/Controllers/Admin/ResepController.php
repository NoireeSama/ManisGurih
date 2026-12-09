<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::with(['detail.bahan', 'produk'])->orderBy('nama_resep')->paginate(12);

        return view('admin.resep.index', compact('resep'));
    }

    public function create()
    {
        $bahan = BahanBaku::orderBy('nama_bahan')->get();

        return view('admin.resep.form', ['resep' => new Resep(['hasil_per_resep' => 1]), 'bahan' => $bahan]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $resep = Resep::create([
                'nama_resep' => $data['nama_resep'],
                'hasil_per_resep' => $data['hasil_per_resep'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            $this->simpanDetail($resep, $data['komposisi']);
        });

        return redirect()->route('admin.resep.index')->with('success', 'Resep berhasil dibuat.');
    }

    public function edit(Resep $resep)
    {
        $resep->load('detail.bahan');
        $bahan = BahanBaku::orderBy('nama_bahan')->get();

        return view('admin.resep.form', compact('resep', 'bahan'));
    }

    public function update(Request $request, Resep $resep)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($resep, $data) {
            $resep->update([
                'nama_resep' => $data['nama_resep'],
                'hasil_per_resep' => $data['hasil_per_resep'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            $resep->detail()->delete();
            $this->simpanDetail($resep, $data['komposisi']);
        });

        return redirect()->route('admin.resep.index')->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Resep $resep)
    {
        if ($resep->produk()->exists()) {
            return back()->with('error', 'Resep masih terhubung ke produk.');
        }
        $resep->delete();

        return redirect()->route('admin.resep.index')->with('success', 'Resep berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_resep' => ['required', 'string', 'max:100'],
            'hasil_per_resep' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'komposisi' => ['required', 'array', 'min:1'],
            'komposisi.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'komposisi.*.jumlah' => ['required', 'numeric', 'gt:0'],
        ]);
    }

    private function simpanDetail(Resep $resep, array $komposisi): void
    {
        // Gabungkan jika bahan yang sama muncul lebih dari sekali.
        $gabung = [];
        foreach ($komposisi as $k) {
            $id = (int) $k['id_bahan'];
            $gabung[$id] = ($gabung[$id] ?? 0) + (float) $k['jumlah'];
        }
        foreach ($gabung as $idBahan => $jumlah) {
            DetailResep::create(['id_resep' => $resep->id_resep, 'id_bahan' => $idBahan, 'jumlah' => $jumlah]);
        }
    }
}
