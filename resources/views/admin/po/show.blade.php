@extends('layouts.admin')
@section('title', 'Pesanan Periode PO')
@section('page-title', $po->nama ?: 'Detail Periode PO')

@section('content')
    <div class="card p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-title-lg">{{ $po->nama ?: 'PO #' . $po->id_po }}</h2>
            <p class="font-body text-body-md text-on-surface-variant">
                {{ tgl($po->tanggal_buka) }} s/d {{ tgl($po->tanggal_tutup) }} &bull; Kuota: {{ $po->jumlahPesananAktif() }} / {{ $po->kuota }}
            </p>
        </div>
        <a href="{{ route('admin.po.index') }}" class="btn btn-outline btn-sm">Kembali</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Ambil</th>
                        <th>Status</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($po->pesanan as $p)
                        <tr>
                            <td class="font-semibold">{{ $p->kode_pesanan }}</td>
                            <td>{{ $p->user?->name }}</td>
                            <td>{{ tgl($p->tanggal_ambil) }}</td>
                            <td><span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                            <td class="num font-semibold">{{ rupiah($p->total) }}</td>
                            <td><a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-on-surface-variant py-6">Belum ada pesanan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
