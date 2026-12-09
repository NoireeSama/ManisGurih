@extends('layouts.admin')
@section('title', 'Laporan Penjualan & Inventaris')
@section('page-title', 'Laporan Operasional')

@section('content')
    <form method="GET" class="card p-4 flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-wrap items-end gap-3">
            <div class="field">
                <label for="dari">Dari Tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}" class="input">
            </div>
            <div class="field">
                <label for="sampai">Sampai Tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="input">
            </div>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </div>
        <a href="{{ route('admin.laporan.export', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-outline">Ekspor Penjualan (CSV)</a>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card label="Omzet Penjualan" :value="rupiah($ringkasan['omzet'])" icon="payments" tone="primary" />
        <x-stat-card label="Pesanan Lunas" :value="$ringkasan['jumlah_pesanan']" icon="receipt_long" tone="success" />
        <x-stat-card label="Total Pembelian Bahan" :value="rupiah($ringkasan['total_pembelian'])" icon="shopping_cart" tone="pink" />
        <x-stat-card label="Bahan Stok Menipis" :value="$ringkasan['bahan_menipis']" icon="warning" tone="warning" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <section class="card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Laporan Penjualan</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th class="num">Total</th></tr></thead>
                    <tbody>
                        @forelse($penjualan as $p)
                            <tr>
                                <td class="font-semibold">{{ $p->kode_pesanan }}</td>
                                <td>{{ tgl($p->tanggal) }}</td>
                                <td>{{ $p->user?->name }}</td>
                                <td><span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                                <td class="num font-semibold">{{ rupiah($p->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-on-surface-variant py-4">Tidak ada data penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Laporan Pembelian Bahan</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Supplier</th><th class="num">Total</th></tr></thead>
                    <tbody>
                        @forelse($pembelian as $b)
                            <tr>
                                <td class="font-semibold">#{{ $b->id_pembelian }}</td>
                                <td>{{ tgl($b->tanggal) }}</td>
                                <td>{{ $b->supplier?->nama_supplier }}</td>
                                <td class="num font-semibold">{{ rupiah($b->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-on-surface-variant py-4">Tidak ada pembelian bahan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Laporan Persediaan Bahan Saat Ini</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Bahan</th><th class="num">Tersedia</th><th class="num">Minimum</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($persediaan as $s)
                            <tr>
                                <td>{{ $s->bahan?->nama_bahan }}</td>
                                <td class="num">{{ angka($s->stok_tersedia) }} {{ $s->bahan?->satuan_default }}</td>
                                <td class="num">{{ angka($s->stok_minimum) }} {{ $s->bahan?->satuan_default }}</td>
                                <td><span class="badge {{ $s->rendah ? 'badge-error' : 'badge-success' }}">{{ $s->rendah ? 'Menipis' : 'Aman' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Laporan Penggunaan Bahan Produksi</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Waktu</th><th>Produksi</th><th>Bahan</th><th class="num">Dipakai</th></tr></thead>
                    <tbody>
                        @forelse($penggunaan as $pg)
                            <tr>
                                <td>{{ tgl($pg->waktu, 'd M Y H:i') }}</td>
                                <td>#{{ $pg->id_produksi }}</td>
                                <td>{{ $pg->bahan?->nama_bahan }}</td>
                                <td class="num font-semibold">{{ angka($pg->jumlah_dipakai) }} {{ $pg->bahan?->satuan_default }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-on-surface-variant py-4">Belum ada penggunaan bahan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
