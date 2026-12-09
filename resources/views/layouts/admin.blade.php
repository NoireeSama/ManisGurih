@extends('layouts.base')

@section('body-class', 'bg-surface text-on-surface font-body min-h-screen flex flex-col lg:flex-row')

@push('assets')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
@endpush

@section('layout')
    <aside data-admin-sidebar class="admin-sidebar p-5 flex flex-col justify-between min-h-screen">
        <div class="flex flex-col gap-6">
            <div class="flex items-center gap-3 px-2">
                <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Logo Manis Gurih" class="w-10 h-10 rounded-full object-cover shadow-sm">
                <div>
                    <p class="font-headline text-title-md text-on-surface">Manis Gurih</p>
                    <p class="font-label text-label-sm text-primary-text">Admin Panel</p>
                </div>
            </div>

            <nav class="flex flex-col gap-1" aria-label="Navigasi Admin">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">dashboard</span><span>Dashboard</span></span>
                </a>
                <a href="{{ route('admin.pesanan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pesanan.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">receipt_long</span><span>Pesanan</span></span>
                </a>
                <a href="{{ route('admin.produk.index') }}" class="admin-nav-link {{ request()->routeIs('admin.produk.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">bakery_dining</span><span>Produk</span></span>
                </a>
                <a href="{{ route('admin.po.index') }}" class="admin-nav-link {{ request()->routeIs('admin.po.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">event_available</span><span>Periode Pre-Order</span></span>
                </a>
                <a href="{{ route('admin.resep.index') }}" class="admin-nav-link {{ request()->routeIs('admin.resep.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">menu_book</span><span>Resep</span></span>
                </a>
                <a href="{{ route('admin.produksi.index') }}" class="admin-nav-link {{ request()->routeIs('admin.produksi.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">precision_manufacturing</span><span>Produksi</span></span>
                </a>
                <a href="{{ route('admin.bahan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.bahan.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">inventory_2</span><span>Bahan Baku &amp; Stok</span></span>
                </a>
                <a href="{{ route('admin.supplier.index') }}" class="admin-nav-link {{ request()->routeIs('admin.supplier.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">local_shipping</span><span>Supplier</span></span>
                </a>
                <a href="{{ route('admin.pembelian.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pembelian.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">shopping_cart</span><span>Pembelian Bahan</span></span>
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.laporan.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">bar_chart</span><span>Laporan</span></span>
                </a>
                <a href="{{ route('admin.notifikasi.index') }}" class="admin-nav-link {{ request()->routeIs('admin.notifikasi.*') ? 'is-active' : '' }}">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">notifications</span><span>Notifikasi</span></span>
                    @if(($adminUnreadCount ?? 0) > 0)
                        <span class="rounded-full bg-primary text-on-primary px-2 py-0.5 font-label text-label-sm tabular-nums">{{ $adminUnreadCount }}</span>
                    @endif
                </a>
            </nav>
        </div>

        <div class="flex flex-col gap-1 pt-4 border-t border-outline-variant">
            <a href="{{ route('landing') }}" class="admin-nav-link">
                <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">storefront</span><span>Lihat Toko</span></span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-nav-link w-full text-error-text hover:bg-error-container cursor-pointer">
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-title-md">logout</span><span>Logout</span></span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-surface-container-low border-b border-outline-variant px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button type="button" data-admin-sidebar-toggle aria-label="Menu Admin" class="lg:hidden w-9 h-9 rounded-full bg-surface-container-lowest border border-outline-variant inline-flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-sm">menu</span>
                </button>
                <span class="font-headline text-title-md text-on-surface">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.notifikasi.index') }}" aria-label="Notifikasi Admin" class="relative w-9 h-9 rounded-full bg-surface-container-lowest border border-outline-variant inline-flex items-center justify-center text-on-surface">
                    <span class="material-symbols-outlined text-title-sm">notifications</span>
                    @if(($adminUnreadCount ?? 0) > 0)
                        <span class="w-2 h-2 rounded-full bg-primary absolute top-1.5 right-1.5"></span>
                    @endif
                </a>
                <div class="inline-flex items-center gap-2 rounded-full bg-surface-container-lowest border border-outline-variant pl-1.5 pr-3 py-1">
                    <span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center justify-center">{{ auth()->user()->initials }}</span>
                    <span class="hidden sm:inline font-label text-label-md text-on-surface">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto flex flex-col gap-6">
            <x-flash />
            @yield('content')
        </main>
    </div>
@endsection
