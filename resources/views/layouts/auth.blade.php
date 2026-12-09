@extends('layouts.base')

@push('assets')
    @vite(['resources/css/auth.css', 'resources/js/auth.js'])
@endpush

@section('layout')
    <main class="auth-split">
        <section class="lg:col-span-6 auth-visual p-8 lg:p-12 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-4 relative z-10">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Logo Manis Gurih" class="w-11 h-11 rounded-full object-cover shadow-sm">
                    <span class="font-headline text-title-lg text-on-surface">Manis Gurih</span>
                </a>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-lowest/90 px-3.5 py-1.5 font-label text-label-md text-on-surface shadow-sm">
                    <span class="material-symbols-outlined text-title-sm text-primary" aria-hidden="true">bakery_dining</span>
                    <span>Segar Setiap Hari</span>
                </span>
            </div>

            <div class="my-8 relative z-10 flex flex-col items-center">
                <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-md border-4 border-surface-container-lowest bg-surface-container-lowest">
                    <div class="aspect-[4/3] bg-gradient-to-br from-soft-peach via-secondary-container to-tertiary-container flex items-center justify-center p-8">
                        <img src="{{ asset('gambar/logo/logo%20magu.png') }}" alt="Bakery Manis Gurih" class="w-40 h-40 rounded-full object-cover shadow-lg border-4 border-surface-container-lowest">
                    </div>
                    <div class="p-5 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-title text-title-md text-on-surface">Nyemil Enak? Manis Gurih Aja!</p>
                            <p class="font-body text-body-sm text-on-surface-variant">Pesan Ready Stock atau ikut periode Pre-Order dengan mudah.</p>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-secondary text-on-secondary inline-flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md">favorite</span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 relative z-10 text-on-surface-variant">
                <p class="font-body text-body-sm">Bakery Manis Gurih &bull; Oleh Prihatin Setiarini</p>
                <a href="{{ route('toko.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface hover:text-primary">
                    <span>Lihat Katalog Tanpa Masuk</span>
                    <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </section>

        <section class="lg:col-span-6 bg-surface-container-low p-8 sm:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full max-w-md flex flex-col gap-6">
                <x-flash />
                @yield('content')
            </div>
        </section>
    </main>
@endsection
