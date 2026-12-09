@extends('layouts.customer')
@section('title', 'Checkout Pesanan')

@section('content')
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-8">
    <div>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Checkout &amp; Konfirmasi Pesanan</h1>
        <p class="font-body text-body-md text-on-surface-variant">Lengkapi jadwal pengambilan sebelum melanjutkan pembayaran via Midtrans.</p>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf
        <div class="lg:col-span-7 flex flex-col gap-6">
            <section class="card p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg">Data Pemesan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-body-md">
                    <div>
                        <p class="text-on-surface-variant text-label-md">Nama</p>
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-label-md">No. HP</p>
                        <p class="font-semibold">{{ auth()->user()->phone ?: '-' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-on-surface-variant text-label-md">Alamat</p>
                        <p class="font-semibold">{{ auth()->user()->address ?: '-' }}</p>
                    </div>
                </div>
            </section>

            <section class="card p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg">Jadwal Pengambilan</h2>

                @if($adaPo)
                    @if($periodeAktif)
                        <div class="alert alert-info">
                            <span class="material-symbols-outlined">event_available</span>
                            <div>
                                <p class="font-semibold">Pesanan ini menyertakan produk Pre-Order ({{ $periodeAktif->nama ?: 'Periode PO' }})</p>
                                <p class="text-body-sm">Sisa kuota: {{ $periodeAktif->sisaKuota() }}. Tanggal pengambilan minimal {{ tgl($minTanggalAmbil) }}.</p>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-error">Saat ini tidak ada periode Pre-Order yang buka. Hapus item Pre-Order untuk melanjutkan.</div>
                    @endif
                @endif

                <div class="field">
                    <label for="tanggal_ambil">Tanggal Pengambilan</label>
                    <input id="tanggal_ambil" type="date" name="tanggal_ambil" min="{{ $minTanggalAmbil }}" value="{{ old('tanggal_ambil', $minTanggalAmbil) }}" class="input @error('tanggal_ambil') is-invalid @enderror" required>
                    @error('tanggal_ambil')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label for="catatan">Catatan untuk Toko (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="2" placeholder="Misal: ucapan ulang tahun, jam pengambilan, dll." class="textarea">{{ old('catatan') }}</textarea>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-5 card p-6 flex flex-col gap-4 sticky top-24">
            <h2 class="font-headline text-title-lg">Ringkasan Pesanan</h2>
            <div class="flex flex-col gap-3 divide-y divide-outline-variant">
                @foreach($lines as $line)
                    <div class="pt-3 first:pt-0 flex justify-between gap-3">
                        <div>
                            <p class="font-title text-title-sm">{{ $line['produk']->nama_produk }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $line['jumlah'] }} &times; {{ rupiah($line['harga']) }} &bull; {{ $line['produk']->jenis_label }}</p>
                        </div>
                        <p class="font-semibold tabular-nums">{{ rupiah($line['subtotal']) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-between items-center">
                <span class="font-title text-title-md">Total Pembayaran</span>
                <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($total) }}</span>
            </div>

            <button type="submit" class="btn btn-primary btn-block py-3" @disabled($adaPo && (! $periodeAktif || $periodeAktif->sisaKuota() <= 0))>
                Buat Pesanan &amp; Lanjut Bayar
            </button>
        </aside>
    </form>
</main>
@endsection
