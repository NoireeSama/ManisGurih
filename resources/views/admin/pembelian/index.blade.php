@extends('layouts.admin')
@section('title', 'Pembelian Bahan')
@section('page-title', 'Pembelian Bahan Baku')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Riwayat pengadaan bahan baku dari supplier.</p>
        <a href="{{ route('admin.pembelian.create') }}" class="btn btn-primary btn-sm">+ Catat Pembelian</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Dicatat Oleh</th>
                        <th class="num">Item</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembelian as $p)
                        <tr>
                            <td class="font-semibold">#{{ $p->id_pembelian }}</td>
                            <td>{{ tgl($p->tanggal) }}</td>
                            <td>{{ $p->supplier?->nama_supplier }}</td>
                            <td>{{ $p->user?->name }}</td>
                            <td class="num">{{ $p->detail_count }}</td>
                            <td class="num font-semibold">{{ rupiah($p->total) }}</td>
                            <td><a href="{{ route('admin.pembelian.show', $p) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Belum ada transaksi pembelian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pembelian->links() }}</div>
    </div>
@endsection
