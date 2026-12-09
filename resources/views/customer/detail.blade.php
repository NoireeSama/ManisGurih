@extends('layouts.customer')
@section('title', $produk->nama_produk)

@section('content')
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-10">
    <nav class="font-label text-label-md text-on-surface-variant flex items-center gap-2">
        <a href="{{ route('landing') }}" class="hover:text-primary">Beranda</a>
        <span>/</span>
        <a href="{{ route('toko.index') }}" class="hover:text-primary">Toko</a>
        <span>/</span>
        <span class="text-on-surface">{{ $produk->nama_produk }}</span>
    </nav>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-6 card overflow-hidden">
            <div class="aspect-[4/3] bg-surface-container">
                @if($produk->gambar_url)
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center gap-3 bg-gradient-to-br from-primary-container via-secondary-container to-tertiary-container text-primary-text">
                        <span class="material-symbols-outlined text-6xl">bakery_dining</span>
                        <span class="font-title text-title-md">{{ $produk->nama_produk }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-6 card p-6 sm:p-8 flex flex-col gap-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $produk->isPreOrder() ? 'badge-pink' : 'badge-success' }}">{{ $produk->jenis_label }}</span>
                @if($produk->kategori)
                    <span class="badge badge-neutral">{{ $produk->kategori->nama_kategori }}</span>
                @endif
            </div>

            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ $produk->nama_produk }}</h1>
            <p class="font-headline text-headline-md text-primary-text tabular-nums">{{ rupiah($produk->harga) }}</p>

            <p class="font-body text-body-lg text-on-surface-variant">{{ $produk->deskripsi ?: 'Kue pilihan dari dapur Manis Gurih.' }}</p>

            <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant flex flex-col gap-1">
                @if($produk->isReady())
                    <p class="font-title text-title-sm text-on-surface">
                        Ketersediaan:
                        <span class="{{ $produk->stok_ready > 0 ? 'text-success-text' : 'text-error-text' }}">
                            {{ $produk->stok_ready > 0 ? "Tersedia ({$produk->stok_ready} pcs)" : 'Stok Habis' }}
                        </span>
                    </p>
                @else
                    @if($periodeAktif)
                        <p class="font-title text-title-sm text-on-surface">{{ $periodeAktif->nama ?: 'Periode Pre-Order Dibuka' }}</p>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Batas pesan: {{ tgl($periodeAktif->tanggal_tutup) }} &bull; Sisa kuota: <strong>{{ $periodeAktif->sisaKuota() }}</strong> pesanan.
                        </p>
                    @else
                        <p class="font-title text-title-sm text-error-text">Saat ini belum ada periode Pre-Order yang dibuka.</p>
                    @endif
                @endif
            </div>

            @php
                $bisaPesan = $produk->isReady() ? $produk->stok_ready > 0 : ($periodeAktif && $periodeAktif->sisaKuota() > 0);
                $maxQty = $produk->isReady() ? max(1, $produk->stok_ready) : 99;
            @endphp

            <form method="POST" action="{{ route('keranjang.tambah') }}" class="flex flex-col gap-4 pt-2">
                @csrf
                <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">

                <div class="flex items-center gap-4">
                    <span class="font-label text-label-lg">Jumlah</span>
                    <div class="qty-control" data-qty-box>
                        <button type="button" data-qty-minus aria-label="Kurangi">-</button>
                        <input type="number" name="jumlah" value="1" min="1" max="{{ $maxQty }}">
                        <button type="button" data-qty-plus aria-label="Tambah">+</button>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary flex-1 py-3" @disabled(! $bisaPesan)>
                        <span class="material-symbols-outlined text-title-sm">add_shopping_cart</span>
                        <span>Tambah ke Keranjang</span>
                    </button>
                    <button type="submit" name="beli_langsung" value="1" class="btn btn-outline py-3" @disabled(! $bisaPesan)>
                        Beli Sekarang
                    </button>
                </div>
            </form>
        </div>
    </section>

    @if($terkait->isNotEmpty())
        <section class="flex flex-col gap-5 pt-4 border-t border-outline-variant">
            <h2 class="font-headline text-headline-sm text-on-surface">Produk Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($terkait as $p)
                    <x-product-card :produk="$p" />
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
