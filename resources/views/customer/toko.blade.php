@extends('layouts.customer')
@section('title', 'Toko & Katalog')

@section('content')
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-8">
    <section class="card bg-surface-container-low p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex flex-col gap-2">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Temukan Kue Favoritmu</h1>
            <p class="font-body text-body-md text-on-surface-variant">Pilih kue Ready Stock yang siap hari ini atau pesan Pre-Order untuk jadwal produksi berikutnya.</p>
            @if($periodeAktif)
                <p class="font-label text-label-md text-primary-text">
                    Pre-Order aktif: {{ $periodeAktif->nama ?: 'Periode PO' }} (sisa kuota {{ $periodeAktif->sisaKuota() }} pesanan, tutup {{ tgl($periodeAktif->tanggal_tutup) }})
                </p>
            @endif
        </div>

        <form method="GET" action="{{ route('toko.index') }}" class="w-full lg:w-96 flex items-center gap-2">
            @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
            @if(request('jenis'))<input type="hidden" name="jenis" value="{{ request('jenis') }}">@endif
            <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined text-title-sm text-outline absolute left-4 pointer-events-none">search</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari bolu, snack, nastar..." class="input pl-11">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </section>

    <!-- Filter -->
    <section class="card p-4 sm:p-5 flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('toko.index', request()->except('kategori', 'page')) }}" class="btn btn-sm {{ !request('kategori') ? 'btn-primary' : 'btn-outline' }}">Semua Kategori</a>
            @foreach($kategori as $kat)
                <a href="{{ route('toko.index', array_merge(request()->except('page'), ['kategori' => $kat->slug])) }}"
                   class="btn btn-sm {{ request('kategori') === $kat->slug ? 'btn-primary' : 'btn-outline' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('toko.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end pt-3 border-t border-outline-variant">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif

            <div class="field">
                <label for="jenis">Jenis Penjualan</label>
                <select id="jenis" name="jenis" class="select">
                    <option value="">Semua Jenis</option>
                    <option value="ready" @selected(request('jenis') === 'ready')>Ready Stock</option>
                    <option value="po" @selected(request('jenis') === 'po')>Pre-Order</option>
                </select>
            </div>
            <div class="field">
                <label for="harga_min">Harga Min (Rp)</label>
                <input id="harga_min" type="number" name="harga_min" min="0" value="{{ request('harga_min') }}" placeholder="0" class="input">
            </div>
            <div class="field">
                <label for="harga_max">Harga Max (Rp)</label>
                <input id="harga_max" type="number" name="harga_max" min="0" value="{{ request('harga_max') }}" placeholder="500000" class="input">
            </div>
            <div class="field">
                <label for="urut">Urutkan</label>
                <select id="urut" name="urut" class="select">
                    <option value="">Terbaru</option>
                    <option value="termurah" @selected(request('urut') === 'termurah')>Harga Terendah</option>
                    <option value="termahal" @selected(request('urut') === 'termahal')>Harga Tertinggi</option>
                    <option value="nama" @selected(request('urut') === 'nama')>Nama A-Z</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1">Terapkan</button>
                <a href="{{ route('toko.index') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </section>

    @if($produk->isEmpty())
        <x-empty-state icon="search_off" title="Produk tidak ditemukan" subtitle="Coba ubah kata kunci atau filter pencarian Anda.">
            <a href="{{ route('toko.index') }}" class="btn btn-primary mt-2">Lihat Semua Produk</a>
        </x-empty-state>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produk as $p)
                <x-product-card :produk="$p" />
            @endforeach
        </div>
        <div>{{ $produk->links() }}</div>
    @endif
</main>
@endsection
