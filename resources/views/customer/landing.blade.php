@extends('layouts.customer')
@section('title', 'Beranda')

@section('content')
<main class="flex-1">
    <!-- Hero -->
    <section class="bg-playful-dots border-b border-outline-variant/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-14 lg:pt-14 lg:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-6">
                <div class="inline-flex items-center gap-2 self-start rounded-full bg-tertiary-container px-4 py-1.5 border border-outline-variant shadow-sm">
                    <span class="material-symbols-outlined text-title-sm text-primary-text">bakery_dining</span>
                    <span class="font-label text-label-md text-on-tertiary-container">Dipanggang Segar Setiap Hari &bull; Bakery Manis Gurih</span>
                </div>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface">
                    Manisnya Hari, <span class="text-primary-text underline decoration-secondary decoration-4 underline-offset-4">Nikmatnya</span> Setiap Gigitan.
                </h1>

                <p class="font-body text-body-lg text-on-surface-variant max-w-prose">
                    Kue rumahan hangat, roti lembut, dan camilan gurih dari bahan pilihan. Pilih menu Ready Stock untuk hari ini atau ikut Pre-Order untuk jadwal produksi berikutnya.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <a href="{{ route('toko.index') }}" class="btn btn-primary px-7 py-3.5">
                        <span>Jelajahi Menu</span>
                        <span class="material-symbols-outlined text-title-sm">arrow_forward</span>
                    </a>
                    <a href="{{ route('toko.index', ['jenis' => 'po']) }}" class="btn btn-outline px-7 py-3.5">
                        <span class="material-symbols-outlined text-title-sm text-primary-text">schedule</span>
                        <span>Ikut Pre-Order</span>
                    </a>
                </div>

                @if($periodeAktif)
                    <div class="alert alert-info">
                        <span class="material-symbols-outlined">event_available</span>
                        <div>
                            <p class="font-semibold">{{ $periodeAktif->nama ?: 'Periode Pre-Order Dibuka' }}</p>
                            <p class="text-body-sm">Tutup {{ tgl($periodeAktif->tanggal_tutup) }} &bull; Sisa kuota: <strong>{{ $periodeAktif->sisaKuota() }} pesanan</strong></p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-6 flex items-center justify-center py-4">
                <div class="relative w-full max-w-md aspect-square flex items-center justify-center">
                    <div class="absolute inset-2 rounded-full bg-tertiary/65 -rotate-6 translate-x-3 -translate-y-2" aria-hidden="true"></div>
                    <div class="absolute inset-6 rounded-full bg-secondary/50 rotate-12 -translate-x-3 translate-y-3" aria-hidden="true"></div>
                    <div class="relative w-[84%] aspect-square rounded-full overflow-hidden border-8 border-surface-container-lowest shadow-lg bg-surface-container-lowest flex items-center justify-center">
                        <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Bakery Manis Gurih" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pencarian cepat -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-7 relative z-20">
        <form action="{{ route('toko.index') }}" method="GET" class="card p-3 sm:p-4 shadow-md flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined text-title-sm text-outline absolute left-4 pointer-events-none">search</span>
                <input type="search" name="q" placeholder="Cari bolu, nastar, snack box, atau kue favoritmu..." class="input pl-11">
            </div>
            <button type="submit" class="btn btn-primary px-6">Cari Kue</button>
        </form>
    </section>

    <!-- Kategori -->
    @if($kategori->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 flex flex-col gap-6">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-headline text-headline-md text-on-surface">Kategori Pilihan</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Temukan varian kue sesuai acara dan seleramu.</p>
                </div>
                <a href="{{ route('toko.index') }}" class="font-label text-label-lg text-primary-text hover:underline">Lihat semua</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($kategori as $kat)
                    <a href="{{ route('toko.index', ['kategori' => $kat->slug]) }}" class="card p-5 hover:border-primary transition-colors flex flex-col gap-2">
                        <span class="w-10 h-10 rounded-2xl bg-primary-container text-primary-text inline-flex items-center justify-center">
                            <span class="material-symbols-outlined">cake</span>
                        </span>
                        <p class="font-title text-title-sm text-on-surface">{{ $kat->nama_kategori }}</p>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $kat->produk_count }} produk</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Pre-Order -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col gap-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <span class="badge badge-pink mb-2">Dibuat Sesuai Pesanan</span>
                <h2 class="font-headline text-headline-md text-on-surface">Menu Pre-Order</h2>
            </div>
            <a href="{{ route('toko.index', ['jenis' => 'po']) }}" class="btn btn-outline btn-sm">Semua Pre-Order</a>
        </div>
        @if($poProduk->isEmpty())
            <x-empty-state icon="event_available" title="Belum ada produk Pre-Order" />
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($poProduk as $p)
                    <x-product-card :produk="$p" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- Ready Stock -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col gap-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <span class="badge badge-success mb-2">Siap Hari Ini</span>
                <h2 class="font-headline text-headline-md text-on-surface">Menu Ready Stock</h2>
            </div>
            <a href="{{ route('toko.index', ['jenis' => 'ready']) }}" class="btn btn-outline btn-sm">Semua Ready Stock</a>
        </div>
        @if($readyProduk->isEmpty())
            <x-empty-state icon="bakery_dining" title="Belum ada produk Ready Stock" subtitle="Silakan cek menu Pre-Order atau kunjungi kembali nanti." />
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($readyProduk as $p)
                    <x-product-card :produk="$p" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- Tentang Kami -->
    <section id="tentang-kami" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="card bg-surface-container-low p-8 sm:p-10 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex flex-col gap-2">
                <span class="material-symbols-outlined text-3xl text-primary">verified</span>
                <h3 class="font-title text-title-md">Bahan Premium &amp; Higienis</h3>
                <p class="font-body text-body-md text-on-surface-variant">Setiap adonan diproses segar tanpa bahan pengawet dengan takaran resep terstandar.</p>
            </div>
            <div class="flex flex-col gap-2">
                <span class="material-symbols-outlined text-3xl text-primary">event_note</span>
                <h3 class="font-title text-title-md">Pre-Order Terjadwal</h3>
                <p class="font-body text-body-md text-on-surface-variant">Sistem kuota dan jadwal ambil yang jelas sehingga kue sampai dalam kondisi paling segar.</p>
            </div>
            <div class="flex flex-col gap-2">
                <span class="material-symbols-outlined text-3xl text-primary">payments</span>
                <h3 class="font-title text-title-md">Pembayaran Midtrans</h3>
                <p class="font-body text-body-md text-on-surface-variant">Mendukung QRIS, Virtual Account, dan berbagai metode pembayaran online secara otomatis.</p>
            </div>
        </div>
    </section>
</main>
@endsection
