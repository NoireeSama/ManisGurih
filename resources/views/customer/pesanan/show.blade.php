@extends('layouts.customer')
@section('title', 'Pesanan ' . $pesanan->kode_pesanan)

@section('content')
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('pesanan.index') }}" class="font-label text-label-md text-primary-text hover:underline">&larr; Kembali ke Riwayat</a>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface mt-1">Pesanan {{ $pesanan->kode_pesanan }}</h1>
            <p class="font-body text-body-md text-on-surface-variant">Tanggal pesan {{ tgl($pesanan->tanggal) }} &bull; Pengambilan {{ tgl($pesanan->tanggal_ambil) }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge {{ $pesanan->status_badge }}">{{ $pesanan->status_label }}</span>
            @if($pesanan->status === \App\Models\Pesanan::MENUNGGU_PEMBAYARAN)
                <a href="{{ route('pembayaran.show', $pesanan->kode_pesanan) }}" class="btn btn-primary btn-sm">Bayar Sekarang</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-7 card p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-lg">Rincian Produk</h2>
            <div class="divide-y divide-outline-variant">
                @foreach($pesanan->detail as $d)
                    <div class="py-3 flex justify-between gap-3">
                        <div>
                            <p class="font-title text-title-sm">{{ $d->nama_produk }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                {{ $d->jumlah }} &times; {{ rupiah($d->harga_satuan) }} &bull;
                                {{ $d->jenis_penjualan === 'po' ? 'Pre-Order' : 'Ready Stock' }}
                            </p>
                        </div>
                        <p class="font-semibold tabular-nums">{{ rupiah($d->subtotal) }}</p>
                    </div>
                @endforeach
            </div>
            @if($pesanan->catatan)
                <p class="font-body text-body-sm text-on-surface-variant bg-surface-container-low p-3 rounded-xl">Catatan: {{ $pesanan->catatan }}</p>
            @endif
            <div class="pt-3 border-t border-outline-variant flex justify-between">
                <span class="font-title text-title-md">Total</span>
                <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($pesanan->total) }}</span>
            </div>
        </section>

        <section class="lg:col-span-5 card p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-lg">Riwayat Status</h2>
            <ol class="flex flex-col gap-3 border-l-2 border-primary-container pl-4">
                @foreach($pesanan->riwayatStatus as $r)
                    <li class="flex flex-col gap-0.5">
                        <span class="font-title text-title-sm">{{ $r->status_label }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $r->keterangan }}</span>
                        <span class="font-label text-label-sm text-outline">{{ tgl($r->waktu, 'd M Y H:i') }} WIB</span>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</main>
@endsection
