@extends('layouts.admin')
@section('title', 'Kelola Resep')
@section('page-title', 'Resep & Komposisi Bahan')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Resep digunakan untuk menghitung kebutuhan bahan baku Pre-Order secara otomatis.</p>
        <a href="{{ route('admin.resep.create') }}" class="btn btn-primary btn-sm">+ Buat Resep</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($resep as $r)
            <article class="card p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-headline text-title-lg">{{ $r->nama_resep }}</h2>
                        <span class="badge badge-info">Hasil: {{ $r->hasil_per_resep }} pcs</span>
                    </div>
                    @if($r->keterangan)<p class="text-body-sm text-on-surface-variant">{{ $r->keterangan }}</p>@endif
                    <ul class="mt-2 divide-y divide-outline-variant text-body-sm">
                        @foreach($r->detail as $d)
                            <li class="py-1.5 flex justify-between">
                                <span>{{ $d->bahan?->nama_bahan }}</span>
                                <span class="font-semibold tabular-nums">{{ angka($d->jumlah) }} {{ $d->bahan?->satuan_default }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex justify-between items-center pt-3 border-t border-outline-variant">
                    <span class="text-label-sm text-on-surface-variant">Dipakai oleh {{ $r->produk->count() }} produk</span>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.resep.edit', $r) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.resep.destroy', $r) }}" data-confirm="Hapus resep ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-2"><x-empty-state icon="menu_book" title="Belum ada resep" /></div>
        @endforelse
    </div>
    <div>{{ $resep->links() }}</div>
@endsection
