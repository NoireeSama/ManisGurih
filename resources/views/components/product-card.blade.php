@props(['produk'])

<article class="card product-card overflow-hidden flex flex-col">
    <a href="{{ route('toko.show', $produk) }}" class="block relative aspect-[4/3] bg-surface-container overflow-hidden">
        @if($produk->gambar_url)
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-br from-primary-container via-secondary-container to-tertiary-container text-primary-text">
                <span class="material-symbols-outlined text-4xl">bakery_dining</span>
                <span class="font-label text-label-sm">{{ $produk->kategori?->nama_kategori ?? 'Bakery Manis Gurih' }}</span>
            </div>
        @endif

        <span class="badge {{ $produk->isPreOrder() ? 'badge-pink' : 'badge-success' }} absolute top-3 left-3 shadow-sm">
            {{ $produk->jenis_label }}
        </span>
    </a>

    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
        <div class="flex flex-col gap-1">
            @if($produk->kategori)
                <span class="font-label text-label-sm text-primary-text">{{ $produk->kategori->nama_kategori }}</span>
            @endif
            <a href="{{ route('toko.show', $produk) }}" class="font-title text-title-md text-on-surface hover:text-primary line-clamp-2">
                {{ $produk->nama_produk }}
            </a>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ $produk->deskripsi }}</p>
        </div>

        <div class="pt-3 border-t border-outline-variant flex items-center justify-between gap-2">
            <div>
                <p class="font-headline text-title-md text-on-surface tabular-nums">{{ rupiah($produk->harga) }}</p>
                <p class="font-label text-label-sm text-on-surface-variant">
                    @if($produk->isReady())
                        {{ $produk->stok_ready > 0 ? "Stok: {$produk->stok_ready}" : 'Stok habis' }}
                    @else
                        Jadwal Pre-Order
                    @endif
                </p>
            </div>
            <a href="{{ route('toko.show', $produk) }}" class="btn btn-primary btn-sm">Lihat</a>
        </div>
    </div>
</article>
