@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="input w-56">
            <select name="jenis" class="select w-40">
                <option value="">Semua Jenis</option>
                <option value="ready" @selected(request('jenis') === 'ready')>Ready Stock</option>
                <option value="po" @selected(request('jenis') === 'po')>Pre-Order</option>
            </select>
            <select name="kategori" class="select w-44">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id_kategori }}"
                        @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th class="num">Harga</th>
                        <th class="num">Stok Ready</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $p)
                        <tr>
                            <td>
                                <p class="font-title text-title-sm">{{ $p->nama_produk }}</p>
                                @if($p->resep)
                                    <p class="text-body-sm text-on-surface-variant">Resep: {{ $p->resep->nama_resep }}</p>
                                @endif
                            </td>
                            <td>{{ $p->kategori?->nama_kategori ?? '-' }}</td>
                            <td><span class="badge {{ $p->isPreOrder() ? 'badge-pink' : 'badge-success' }}">
                                {{ $p->jenis_label }}
                            </span></td>
                            <td class="num font-semibold">{{ rupiah($p->harga) }}</td>
                            <td class="num">
                                @if($p->isReady())
                                    <span class="{{ $p->stok_rendah ? 'text-error-text font-semibold' : '' }}">
                                        {{ $p->stok_ready }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge {{ $p->aktif ? 'badge-success' : 'badge-neutral' }}">
                                {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.produk.destroy', $p) }}"
                                          data-confirm="Hapus atau nonaktifkan produk ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $produk->links() }}</div>
    </div>
@endsection
