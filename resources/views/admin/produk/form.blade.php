@extends('layouts.admin')
@section('title', $produk->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page-title', $produk->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="card p-6 max-w-3xl">
        <form method="POST"
              action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}"
              enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            @if($produk->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama_produk">Nama Produk</label>
                <input id="nama_produk" type="text" name="nama_produk"
                       value="{{ old('nama_produk', $produk->nama_produk) }}" class="input" required>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori" class="select">
                        <option value="">-- Tanpa Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id_kategori }}"
                              @selected(old('id_kategori', $produk->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="id_resep">Resep Produksi (opsional)</label>
                    <select id="id_resep" name="id_resep" class="select">
                        <option value="">-- Tanpa Resep --</option>
                        @foreach($resep as $r)
                            <option value="{{ $r->id_resep }}"
                                @selected(old('id_resep', $produk->id_resep) == $r->id_resep)>{{ $r->nama_resep }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="harga">Harga Jual (Rp)</label>
                    <input id="harga" type="number" name="harga" min="0" step="500"
                           value="{{ old('harga', $produk->harga ?? 0) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="jenis_penjualan">Jenis Penjualan</label>
                    <select id="jenis_penjualan" name="jenis_penjualan" class="select" required>
                        <option value="ready"
                            @selected(old('jenis_penjualan', $produk->jenis_penjualan) === 'ready')>Ready Stock</option>
                        <option value="po"
                            @selected(old('jenis_penjualan', $produk->jenis_penjualan) === 'po')>Pre-Order</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="stok_ready">Stok Ready</label>
                    <input id="stok_ready" type="number" name="stok_ready" min="0"
                           value="{{ old('stok_ready', $produk->stok_ready ?? 0) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="stok_minimum">Stok Minimum</label>
                    <input id="stok_minimum" type="number" name="stok_minimum" min="0"
                           value="{{ old('stok_minimum', $produk->stok_minimum ?? 0) }}" class="input" required>
                </div>
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="textarea">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <div class="field">
                <label for="gambar">Foto Produk (JPG/PNG/WEBP, maks 2 MB)</label>
                <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="input">
                @if($produk->gambar_url)
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}"
                         class="w-28 h-28 object-cover rounded-2xl mt-2 border border-outline-variant">
                @endif
            </div>

            <label class="inline-flex items-center gap-2 font-body text-body-md cursor-pointer">
                <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $produk->aktif))
                       class="rounded border-outline-variant text-primary focus:ring-primary">
                <span>Produk aktif dan tampil di toko</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
