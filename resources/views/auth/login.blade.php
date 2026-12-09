@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
    <header class="flex flex-col gap-2">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Selamat Datang Kembali!</h1>
        <p class="font-body text-body-lg text-on-surface-variant">Masuk untuk memesan kue favoritmu dan pantau status pesanan.</p>
    </header>

    <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4" novalidate>
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="input @error('email') is-invalid @enderror" required autofocus>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="password-wrap">
                <input id="password" type="password" name="password" placeholder="Masukkan password" class="input @error('password') is-invalid @enderror" required>
                <button type="button" class="password-toggle" data-toggle-password="#password" aria-label="Tampilkan atau sembunyikan password" aria-pressed="false">
                    <span class="material-symbols-outlined text-title-sm">visibility</span>
                </button>
            </div>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <label class="inline-flex items-center gap-2 font-body text-body-md text-on-surface-variant cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-primary">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn btn-primary btn-block py-3">Masuk</button>
    </form>

    <p class="font-body text-body-md text-on-surface-variant text-center">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-primary-text hover:underline">Daftar Sekarang</a>
    </p>
@endsection
