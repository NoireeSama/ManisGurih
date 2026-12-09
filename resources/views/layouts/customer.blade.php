@extends('layouts.base')

@push('assets')
    @vite(['resources/css/customer.css', 'resources/js/customer.js'])
@endpush

@section('layout')
    <header class="bg-surface-container-low/95 backdrop-blur border-b border-outline-variant sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-3 shrink-0">
                <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Logo Manis Gurih" class="w-11 h-11 rounded-full object-cover shadow-sm">
                <span class="font-headline text-title-lg text-on-surface">Manis Gurih</span>
            </a>

            <nav class="hidden md:flex items-center gap-7" aria-label="Navigasi utama">
                <a href="{{ route('landing') }}" class="font-label text-label-lg {{ request()->routeIs('landing') ? 'text-primary-text font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}">Beranda</a>
                <a href="{{ route('toko.index') }}" class="font-label text-label-lg {{ request()->routeIs('toko.*') ? 'text-primary-text font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}">Toko</a>
                <a href="{{ route('landing') }}#tentang-kami" class="font-label text-label-lg text-on-surface-variant hover:text-on-surface">Tentang Kami</a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('pesanan.index') }}" class="font-label text-label-lg {{ request()->routeIs('pesanan.*') ? 'text-primary-text font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}">Riwayat Pesanan</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="font-label text-label-lg text-primary-text font-semibold">Admin Panel</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('notifikasi.index') }}" aria-label="Notifikasi" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-container-lowest hover:bg-primary-container border border-outline-variant text-on-surface">
                            <span class="material-symbols-outlined text-title-md">notifications</span>
                            @if(($unreadCount ?? 0) > 0)
                                <span class="w-2.5 h-2.5 rounded-full bg-primary absolute top-1.5 right-1.5"></span>
                            @endif
                        </a>
                    @endif
                @endauth

                <a href="{{ route('keranjang.index') }}" aria-label="Keranjang belanja" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-container-lowest hover:bg-primary-container border border-outline-variant text-on-surface">
                    <span class="material-symbols-outlined text-title-md">shopping_bag</span>
                    @if(($cartCount ?? 0) > 0)
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-primary text-on-primary font-label text-label-sm tabular-nums absolute -top-1 -right-1">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('profil.edit') }}" class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest hover:bg-surface-container border border-outline-variant pl-1.5 pr-3 py-1">
                            <span class="w-7 h-7 rounded-full bg-secondary text-on-secondary font-label text-label-sm inline-flex items-center justify-center">{{ auth()->user()->initials }}</span>
                            <span class="hidden xl:inline font-label text-label-md text-on-surface">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm hidden sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
                @endauth

                <button type="button" data-mobile-menu-btn aria-expanded="false" aria-label="Buka menu" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        <nav data-mobile-nav class="mobile-nav md:hidden flex-col gap-2 px-4 pb-4 border-t border-outline-variant bg-surface-container-low">
            <a href="{{ route('landing') }}" class="py-2 font-label text-label-lg">Beranda</a>
            <a href="{{ route('toko.index') }}" class="py-2 font-label text-label-lg">Toko</a>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('pesanan.index') }}" class="py-2 font-label text-label-lg">Riwayat Pesanan</a>
                    <a href="{{ route('profil.edit') }}" class="py-2 font-label text-label-lg">Profil &amp; Akun</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block">Keluar</button>
                </form>
            @else
                <div class="flex gap-2 pt-2">
                    <a href="{{ route('login') }}" class="btn btn-outline flex-1">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary flex-1">Daftar</a>
                </div>
            @endauth
        </nav>
    </header>

    @if(session('success') || session('error') || session('info') || session('warning'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-6">
            <x-flash />
        </div>
    @endif

    @yield('content')

    <footer class="mt-auto bg-chocolate-surface text-on-chocolate-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Logo Manis Gurih" class="w-10 h-10 rounded-full object-cover">
                    <span class="font-headline text-title-lg">Bakery Manis Gurih</span>
                </div>
                <p class="font-body text-body-md text-soft-peach/90">Kue rumahan hangat, roti lembut, dan camilan gurih yang dibuat segar dari bahan pilihan.</p>
            </div>
            <div class="flex flex-col gap-2">
                <p class="font-title text-title-sm">Menu Cepat</p>
                <a href="{{ route('toko.index') }}" class="font-body text-body-md text-soft-peach/85 hover:text-white">Katalog Produk</a>
                <a href="{{ route('toko.index', ['jenis' => 'ready']) }}" class="font-body text-body-md text-soft-peach/85 hover:text-white">Produk Ready Stock</a>
                <a href="{{ route('toko.index', ['jenis' => 'po']) }}" class="font-body text-body-md text-soft-peach/85 hover:text-white">Produk Pre-Order</a>
            </div>
            <div class="flex flex-col gap-2">
                <p class="font-title text-title-sm">Informasi Toko</p>
                <p class="font-body text-body-md text-soft-peach/85">Dikelola oleh Prihatin Setiarini</p>
                <p class="font-body text-body-md text-soft-peach/85">Pembayaran aman melalui Midtrans Snap</p>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center font-body text-body-sm text-soft-peach/75">
            &copy; {{ date('Y') }} Bakery Manis Gurih. Seluruh hak cipta dilindungi.
        </div>
    </footer>
@endsection
