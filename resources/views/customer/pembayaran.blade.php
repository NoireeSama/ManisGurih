@extends('layouts.customer')
@section('title', 'Pembayaran ' . $pesanan->kode_pesanan)

@section('content')
<main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Pembayaran Pesanan</h1>
            <p class="font-body text-body-md text-on-surface-variant">Kode Pesanan: <strong class="text-on-surface">{{ $pesanan->kode_pesanan }}</strong></p>
        </div>
        <span class="badge {{ $pesanan->status_badge }}">{{ $pesanan->status_label }}</span>
    </div>

    <div data-payment-feedback class="alert is-hidden"></div>

    @if(! $midtransConfigured)
        <div class="alert alert-warning">
            <span class="material-symbols-outlined">info</span>
            <div>
                <p class="font-semibold">Gateway Pembayaran Midtrans Belum Dikonfigurasi</p>
                <p class="text-body-sm">Kredensial <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> belum diisi pada server. Silakan hubungi admin untuk mengaktifkan pembayaran online.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        <section class="md:col-span-7 card p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-lg">Rincian Item</h2>
            <div class="divide-y divide-outline-variant">
                @foreach($pesanan->detail as $d)
                    <div class="py-3 flex justify-between gap-3">
                        <div>
                            <p class="font-title text-title-sm">{{ $d->nama_produk }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $d->jumlah }} &times; {{ rupiah($d->harga_satuan) }}</p>
                        </div>
                        <p class="font-semibold tabular-nums">{{ rupiah($d->subtotal) }}</p>
                    </div>
                @endforeach
            </div>
            <div class="pt-3 border-t border-outline-variant flex justify-between items-center">
                <span class="font-title text-title-md">Total Tagihan</span>
                <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($pesanan->total) }}</span>
            </div>
        </section>

        <aside class="md:col-span-5 card p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-lg">Status Transaksi</h2>
            @if($transaksi)
                <div class="flex justify-between text-body-md">
                    <span class="text-on-surface-variant">Status Pembayaran</span>
                    <span class="badge {{ $transaksi->status_badge }}">{{ $transaksi->status_label }}</span>
                </div>
                @if($transaksi->payment_type)
                    <div class="flex justify-between text-body-md">
                        <span class="text-on-surface-variant">Metode</span>
                        <span class="font-medium uppercase">{{ str_replace('_', ' ', $transaksi->payment_type) }}</span>
                    </div>
                @endif
                @if($transaksi->kedaluwarsa_pada && $pesanan->status === \App\Models\Pesanan::MENUNGGU_PEMBAYARAN)
                    <div class="flex justify-between text-body-sm text-on-surface-variant">
                        <span>Batas Bayar</span>
                        <span>{{ tgl($transaksi->kedaluwarsa_pada, 'd M Y H:i') }} WIB</span>
                    </div>
                @endif
            @endif

            @if($pesanan->status === \App\Models\Pesanan::MENUNGGU_PEMBAYARAN)
                <button type="button"
                        data-midtrans-pay
                        data-token-url="{{ route('pembayaran.token', $pesanan->kode_pesanan) }}"
                        class="btn btn-primary btn-block py-3"
                        @disabled(! $midtransConfigured)>
                    Bayar Sekarang (Midtrans)
                </button>

                <form method="POST" action="{{ route('pembayaran.sinkron', $pesanan->kode_pesanan) }}" data-sinkron-form>
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block" @disabled(! $midtransConfigured)>
                        Cek Status Pembayaran
                    </button>
                </form>
            @endif

            <a href="{{ route('pesanan.show', $pesanan->kode_pesanan) }}" class="btn btn-outline btn-block">Lihat Detail &amp; Lacak Pesanan</a>
        </aside>
    </div>
</main>
@endsection

@push('scripts')
    @if($midtransConfigured)
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endif
@endpush
