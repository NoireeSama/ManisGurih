@extends('layouts.customer')
@section('title', 'Riwayat Pesanan')

@section('content')
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Riwayat Pesanan</h1>
            <p class="font-body text-body-md text-on-surface-variant">Pantau status pembayaran dan kesiapan pesanan Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pesanan.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline' }}">Semua</a>
            @foreach(\App\Models\Pesanan::LABEL as $kode => $label)
                <a href="{{ route('pesanan.index', ['status' => $kode]) }}" class="btn btn-sm {{ request('status') === $kode ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    @if($pesanan->isEmpty())
        <x-empty-state icon="receipt_long" title="Belum ada pesanan" subtitle="Mulai jelajahi katalog kami untuk membuat pesanan pertama Anda.">
            <a href="{{ route('toko.index') }}" class="btn btn-primary mt-2">Ke Halaman Toko</a>
        </x-empty-state>
    @else
        <div class="flex flex-col gap-4">
            @foreach($pesanan as $p)
                <article class="card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-headline text-title-md">{{ $p->kode_pesanan }}</span>
                            <span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span>
                            @if($p->transaksi)
                                <span class="badge {{ $p->transaksi->status_badge }}">Bayar: {{ $p->transaksi->status_label }}</span>
                            @endif
                        </div>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Dipesan {{ tgl($p->tanggal) }} &bull; Ambil {{ tgl($p->tanggal_ambil) }} &bull; {{ $p->detail->count() }} item
                        </p>
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-4">
                        <p class="font-headline text-title-lg text-primary-text tabular-nums">{{ rupiah($p->total) }}</p>
                        @if($p->status === \App\Models\Pesanan::MENUNGGU_PEMBAYARAN)
                            <a href="{{ route('pembayaran.show', $p->kode_pesanan) }}" class="btn btn-primary btn-sm">Bayar</a>
                        @endif
                        <a href="{{ route('pesanan.show', $p->kode_pesanan) }}" class="btn btn-outline btn-sm">Detail</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div>{{ $pesanan->links() }}</div>
    @endif
</main>
@endsection
