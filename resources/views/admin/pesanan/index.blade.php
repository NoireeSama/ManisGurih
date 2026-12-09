@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')
    <form method="GET" class="card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="field">
            <label for="q">Cari</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Kode / nama..." class="input">
        </div>
        <div class="field">
            <label for="status">Status Pesanan</label>
            <select id="status" name="status" class="select">
                <option value="">Semua</option>
                @foreach(\App\Models\Pesanan::LABEL as $k => $l)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status_bayar">Pembayaran</label>
            <select id="status_bayar" name="status_bayar" class="select">
                <option value="">Semua</option>
                @foreach(\App\Models\Transaksi::LABEL as $k => $l)
                    <option value="{{ $k }}" @selected(request('status_bayar') === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="dari">Dari</label>
            <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="input">
        </div>
        <div class="field">
            <label for="sampai">Sampai</label>
            <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="input">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary flex-1">Filter</button>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tgl Pesan</th>
                        <th>Tgl Ambil</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $p)
                        <tr>
                            <td class="font-semibold">{{ $p->kode_pesanan }}</td>
                            <td>{{ $p->user?->name }}</td>
                            <td>{{ tgl($p->tanggal) }}</td>
                            <td>{{ tgl($p->tanggal_ambil) }}</td>
                            <td><span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                            <td>
                                @if($p->transaksi)
                                    <span class="badge {{ $p->transaksi->status_badge }}">{{ $p->transaksi->status_label }}</span>
                                @endif
                            </td>
                            <td class="num font-semibold">{{ rupiah($p->total) }}</td>
                            <td><a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-outline btn-sm">Kelola</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-on-surface-variant py-6">Tidak ada pesanan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pesanan->links() }}</div>
    </div>
@endsection
