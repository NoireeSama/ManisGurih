@extends('layouts.admin')
@section('title', 'Detail Pembelian #' . $pembelian->id_pembelian)
@section('page-title', 'Detail Pembelian #' . $pembelian->id_pembelian)

@section('content')
    <div class="flex justify-between items-center">
        <a href="{{ route('admin.pembelian.index') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
    </div>

    <div class="card p-6 flex flex-col gap-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div><p class="text-label-md text-on-surface-variant">Supplier</p><p class="font-semibold">{{ $pembelian->supplier?->nama_supplier }}</p></div>
            <div><p class="text-label-md text-on-surface-variant">Tanggal</p><p class="font-semibold">{{ tgl($pembelian->tanggal) }}</p></div>
            <div><p class="text-label-md text-on-surface-variant">Dicatat Oleh</p><p class="font-semibold">{{ $pembelian->user?->name }}</p></div>
        </div>

        <div class="table-wrap pt-4 border-t border-outline-variant">
            <table class="table">
                <thead>
                    <tr>
                        <th>Bahan Baku</th>
                        <th class="num">Jumlah</th>
                        <th class="num">Harga Satuan</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembelian->detail as $d)
                        <tr>
                            <td class="font-title text-title-sm">{{ $d->bahan?->nama_bahan }}</td>
                            <td class="num">{{ angka($d->jumlah) }} {{ $d->bahan?->satuan_default }}</td>
                            <td class="num">{{ rupiah($d->harga_satuan) }}</td>
                            <td class="num font-semibold">{{ rupiah($d->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end items-center gap-4 pt-3 border-t border-outline-variant">
            <span class="font-title text-title-md">Total:</span>
            <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($pembelian->total) }}</span>
        </div>
    </div>
@endsection
