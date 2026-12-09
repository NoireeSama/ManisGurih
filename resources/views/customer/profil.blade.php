@extends('layouts.customer')
@section('title', 'Profil Saya')

@section('content')
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-8">
    <div class="flex items-center gap-4">
        <span class="w-16 h-16 rounded-full bg-secondary text-on-secondary font-headline text-headline-sm inline-flex items-center justify-center">{{ $user->initials }}</span>
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ $user->name }}</h1>
            <p class="font-body text-body-md text-on-surface-variant">{{ $user->email }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <section class="card p-6 flex flex-col gap-5">
            <h2 class="font-headline text-title-lg">Informasi Pribadi</h2>
            <form method="POST" action="{{ route('profil.update') }}" class="flex flex-col gap-4">
                @csrf @method('PUT')
                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" value="{{ $user->email }}" class="input opacity-70" disabled>
                </div>
                <div class="field">
                    <label for="phone">No. HP / WhatsApp</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address" rows="3" class="textarea" required>{{ old('address', $user->address) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary self-start">Simpan Perubahan</button>
            </form>
        </section>

        <section class="card p-6 flex flex-col gap-5">
            <h2 class="font-headline text-title-lg">Ubah Password</h2>
            <form method="POST" action="{{ route('profil.password') }}" class="flex flex-col gap-4">
                @csrf @method('PUT')
                <div class="field">
                    <label for="current_password">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" class="input" required>
                </div>
                <div class="field">
                    <label for="password">Password Baru</label>
                    <input id="password" type="password" name="password" class="input" required>
                    <span class="field-hint">Minimal 8 karakter, kombinasi huruf &amp; angka.</span>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
                </div>
                <button type="submit" class="btn btn-outline self-start">Perbarui Password</button>
            </form>
        </section>
    </div>
</main>
@endsection
