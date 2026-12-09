@extends('layouts.admin')
@section('title', 'Periode Pre-Order')
@section('page-title', 'Periode Pre-Order')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Atur jadwal buka-tutup serta kuota maksimal pesanan Pre-Order.</p>
        <a href="{{ route('admin.po.create') }}" class="btn btn-primary btn-sm">+ Buat Periode PO</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Periode</th>
                        <th>Tanggal Buka</th>
                        <th>Tanggal Tutup</th>
                        <th class="num">Kuota</th>
                        <th class="num">Terisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periode as $po)
                        <tr>
                            <td class="font-title text-title-sm">{{ $po->nama ?: 'PO #' . $po->id_po }}</td>
                            <td>{{ tgl($po->tanggal_buka) }}</td>
                            <td>{{ tgl($po->tanggal_tutup) }}</td>
                            <td class="num">{{ $po->kuota }}</td>
                            <td class="num">{{ $po->jumlahPesananAktif() }}</td>
                            <td>
                                <span class="badge {{ $po->status === 'buka' ? 'badge-success' : ($po->status === 'tutup' ? 'badge-warning' : 'badge-neutral') }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.po.show', $po) }}" class="btn btn-outline btn-sm">Pesanan</a>
                                    <a href="{{ route('admin.po.edit', $po) }}" class="btn btn-outline btn-sm">Edit</a>
                                    @if($po->status === 'buka')
                                        <form method="POST" action="{{ route('admin.po.tutup', $po) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Tutup PO</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Belum ada periode Pre-Order.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $periode->links() }}</div>
    </div>
@endsection
