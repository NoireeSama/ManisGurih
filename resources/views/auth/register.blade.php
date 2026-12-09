@extends('layouts.auth')
@section('title', 'Daftar Akun')

@section('content')
    <header class="flex flex-col gap-2">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Buat Akun Baru</h1>
        <p class="font-body text-body-md text-on-surface-variant">Daftar sebagai pelanggan untuk mulai memesan kue Ready Stock atau Pre-Order.</p>
    </header>

    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4" novalidate>
        @csrf
        <div class="field">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Siti Rahmawati" class="input @error('name') is-invalid @enderror" required>
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="input @error('email') is-invalid @enderror" required>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="phone">No. HP / WhatsApp</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="input @error('phone') is-invalid @enderror" required>
                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="field">
            <label for="address">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" placeholder="Jalan, nomor rumah, kecamatan, kota" class="textarea @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
            @error('address')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input id="password" type="password" name="password" placeholder="Min. 8 karakter" class="input @error('password') is-invalid @enderror" required>
                    <button type="button" class="password-toggle" data-toggle-password="#password" aria-label="Tampilkan password" aria-pressed="false">
                        <span class="material-symbols-outlined text-title-sm">visibility</span>
                    </button>
                </div>
                <span class="field-hint">Minimal 8 karakter, kombinasi huruf &amp; angka.</span>
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="password-wrap">
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" class="input" required>
                    <button type="button" class="password-toggle" data-toggle-password="#password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                        <span class="material-symbols-outlined text-title-sm">visibility</span>
                    </button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block py-3">Daftar Sekarang</button>
    </form>

    <p class="font-body text-body-md text-on-surface-variant text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-primary-text hover:underline">Masuk di sini</a>
    </p>
@endsection
