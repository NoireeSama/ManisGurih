@extends('layouts.admin')
@section('title', 'Produksi Pre-Order')
@section('page-title', 'Produksi Pre-Order')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">
            Rencanakan produksi batch Pre-Order dan hitung kebutuhan bahan otomatis.
        </p>
        <a href="{{ route('admin.produksi.create') }}" class="btn btn-primary btn-sm">+ Rencana Produksi</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Periode PO</th>
                        <th>Tanggal Produksi</th>
                        <th>Status</th>
                        <th>Bahan Terpotong</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produksi as $p)
                        <tr>
                            <td class="font-semibold">#{{ $p->id_produksi }}</td>
                            <td>{{ $p->periodePo?->nama ?: '-' }}</td>
                            <td>{{ tgl($p->tanggal_produksi) }}</td>
                            <td><span class="badge
                                {{ $p->status_produksi === 'selesai' ? 'badge-success' :
                                  ($p->status_produksi === 'berjalan' ? 'badge-pink' : 'badge-warning') }}">
                                  {{ ucfirst($p->status_produksi) }}
                            </span></td>
                            <td>{{ $p->bahan_terpotong ? 'Ya' : 'Belum' }}</td>
                            <td><a href="{{ route('admin.produksi.show', $p) }}"
                                   class="btn btn-outline btn-sm">Detail &amp; Kalkulasi</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-on-surface-variant py-6">Belum ada jadwal produksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $produksi->links() }}</div>
    </div>
@endsection
