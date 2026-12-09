@extends('layouts.customer')
@section('title', 'Keranjang Belanja')

@section('content')
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-8">
    <div>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Keranjang Belanja</h1>
        <p class="font-body text-body-md text-on-surface-variant">Periksa kembali jumlah dan jenis produk sebelum melanjutkan ke pembayaran.</p>
    </div>

    @if($lines->isEmpty())
        <x-empty-state icon="shopping_bag" title="Keranjang masih kosong" subtitle="Yuk pilih kue favoritmu di halaman toko.">
            <a href="{{ route('toko.index') }}" class="btn btn-primary mt-2">Jelajahi Toko</a>
        </x-empty-state>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 flex flex-col gap-4">
                @foreach($lines as $line)
                    @php $p = $line['produk']; @endphp
                    <div class="card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 rounded-2xl bg-surface-container overflow-hidden shrink-0 flex items-center justify-center">
                                @if($p->gambar_url)
                                    <img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-3xl text-primary">bakery_dining</span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="badge {{ $p->isPreOrder() ? 'badge-pink' : 'badge-success' }} self-start">{{ $p->jenis_label }}</span>
                                <a href="{{ route('toko.show', $p) }}" class="font-title text-title-md text-on-surface hover:text-primary">{{ $p->nama_produk }}</a>
                                <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ rupiah($line['harga']) }} / pcs</p>
                                @if(! $line['tersedia'])
                                    <p class="font-label text-label-sm text-error-text">{{ $line['pesan'] }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <form method="POST" action="{{ route('keranjang.ubah', $p) }}">
                                @csrf @method('PATCH')
                                <div class="qty-control" data-qty-box data-auto-submit="true">
                                    <button type="button" data-qty-minus aria-label="Kurangi">-</button>
                                    <input type="number" name="jumlah" value="{{ $line['jumlah'] }}" min="1" max="{{ $p->isReady() ? max(1, $p->stok_ready) : 99 }}" onchange="this.form.submit()">
                                    <button type="button" data-qty-plus aria-label="Tambah">+</button>
                                </div>
                            </form>

                            <p class="font-headline text-title-md tabular-nums min-w-24 text-right">{{ rupiah($line['subtotal']) }}</p>

                            <form method="POST" action="{{ route('keranjang.hapus', $p) }}">
                                @csrf @method('DELETE')
                                <button type="submit" aria-label="Hapus {{ $p->nama_produk }}" class="w-9 h-9 rounded-full hover:bg-error-container text-error-text inline-flex items-center justify-center cursor-pointer">
                                    <span class="material-symbols-outlined text-title-sm">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="lg:col-span-4 card p-6 flex flex-col gap-4 sticky top-24">
                <h2 class="font-headline text-title-lg">Ringkasan Belanja</h2>
                <div class="flex justify-between font-body text-body-md text-on-surface-variant">
                    <span>Total Item</span>
                    <span class="tabular-nums">{{ $lines->sum('jumlah') }} pcs</span>
                </div>
                <div class="pt-3 border-t border-outline-variant flex justify-between items-center">
                    <span class="font-title text-title-md">Total Bayar</span>
                    <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($total) }}</span>
                </div>

                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-block py-3 {{ $bisaCheckout ? '' : 'pointer-events-none opacity-50' }}">
                            Lanjut ke Checkout
                        </a>
                    @else
                        <div class="alert alert-warning text-body-sm">Akun admin tidak dapat melakukan pembelian.</div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-block py-3">Masuk untuk Checkout</a>
                @endauth

                <a href="{{ route('toko.index') }}" class="btn btn-outline btn-block">Tambah Kue Lainnya</a>
            </aside>
        </div>
    @endif
</main>
@endsection
