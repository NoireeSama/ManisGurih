<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['kategori', 'resep'])->latest('id_produk');

        if ($q = trim((string) $request->input('q'))) {
            $query->where('nama_produk', 'like', "%{$q}%");
        }
        if (in_array($request->input('jenis'), [Produk::READY, Produk::PO], true)) {
            $query->where('jenis_penjualan', $request->input('jenis'));
        }
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->input('kategori'));
        }

        $produk = $query->paginate(12)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('produk', 'kategori'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $resep = Resep::orderBy('nama_resep')->get();

        return view('admin.produk.form',['produk' => new Produk(['aktif' => true, 'jenis_penjualan' => Produk::READY]), 'kategori' => $kategori, 'resep' => $resep]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['slug'] = $this->slugUnik($data['nama_produk']);
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $resep = Resep::orderBy('nama_resep')->get();

        return view('admin.produk.form', compact('produk', 'kategori', 'resep'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);
        $data['aktif'] = $request->boolean('aktif');

        if ($data['nama_produk'] !== $produk->nama_produk) {
            $data['slug'] = $this->slugUnik($data['nama_produk'], $produk->id_produk);
        }

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->detailPesanan()->exists()) {
            $produk->update(['aktif' => false]);

            return redirect()->route('admin.produk.index')->with('info', 'Produk pernah dipesan sehingga dinonaktifkan (tidak dihapus).');
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_produk' => ['required', 'string', 'max:100'],
            'id_kategori' => ['nullable', 'integer', 'exists:kategori,id_kategori'],
            'id_resep' => ['nullable', 'integer', 'exists:resep,id_resep'],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'jenis_penjualan' => ['required', 'in:ready,po'],
            'stok_ready' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'gambar.image' => 'File harus berupa gambar (JPG, JPEG, PNG, atau WEBP).',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function slugUnik(string $nama, ?int $kecualiId = null): string
    {
        $base = Str::slug($nama) ?: 'produk';
        $slug = $base;
        $i = 1;
        while (Produk::where('slug', $slug)
            ->when($kecualiId, fn ($q) => $q->where('id_produk', '!=', $kecualiId))
            ->exists()) {
            $slug = "{$base}-" . (++$i);
        }

        return $slug;
    }
}
