@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Selamat datang, {{ Str::words(auth()->user()->name, 1, '') }}</h1>
            <p class="font-body text-body-md text-on-surface-variant">Ringkasan operasional Bakery Manis Gurih hari ini.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm">+ Produk Baru</a>
            <a href="{{ route('admin.po.create') }}" class="btn btn-outline btn-sm">+ Periode PO</a>
            <a href="{{ route('admin.pembelian.create') }}" class="btn btn-outline btn-sm">+ Pembelian Bahan</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <x-stat-card label="Total Penjualan" :value="rupiah($totalPenjualan)" icon="payments" tone="primary" />
        <x-stat-card label="Total Pesanan" :value="number_format($totalPesanan, 0, ',', '.')" icon="receipt_long" tone="success" />
        <x-stat-card label="Menunggu Pembayaran" :value="$menungguBayar" icon="hourglass_top" tone="warning" />
        <x-stat-card label="Periode PO Aktif" :value="$poAktif" icon="event_available" tone="pink" />
        <x-stat-card label="Produk Aktif" :value="$produkTersedia" icon="bakery_dining" tone="primary" />
        <x-stat-card label="Bahan Stok Menipis" :value="$bahanMenipis->count()" icon="warning" :tone="$bahanMenipis->isNotEmpty() ? 'warning' : 'success'" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-7 card p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-lg">Penjualan 7 Hari Terakhir</h2>
                <a href="{{ route('admin.laporan.index') }}" class="font-label text-label-md text-primary-text hover:underline">Lihat Laporan</a>
            </div>
            @php $max = max(1, (float) $statistikHarian->max('total')); @endphp
            <div class="flex flex-col gap-3">
                @foreach($statistikHarian as $row)
                    <div class="grid grid-cols-12 items-center gap-3 text-body-sm">
                        <span class="col-span-3 text-on-surface-variant">{{ $row['label'] }}</span>
                        <div class="col-span-5 stat-bar-track">
                            <div class="stat-bar-fill" style="width: {{ round(($row['total'] / $max) * 100) }}%"></div>
                        </div>
                        <span class="col-span-4 text-right font-semibold tabular-nums">{{ rupiah($row['total']) }} ({{ $row['jumlah'] }})</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="lg:col-span-5 card p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-lg">Peringatan Stok Bahan</h2>
                <a href="{{ route('admin.bahan.index', ['menipis' => 1]) }}" class="font-label text-label-md text-primary-text hover:underline">Kelola</a>
            </div>
            @if($bahanMenipis->isEmpty())
                <p class="font-body text-body-md text-success-text">Semua stok bahan baku dalam kondisi aman.</p>
            @else
                <ul class="divide-y divide-outline-variant">
                    @foreach($bahanMenipis as $s)
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-title text-title-sm">{{ $s->bahan?->nama_bahan }}</p>
                                <p class="font-body text-body-sm text-on-surface-variant">Minimum: {{ angka($s->stok_minimum) }} {{ $s->bahan?->satuan_default }}</p>
                            </div>
                            <span class="badge badge-error">{{ angka($s->stok_tersedia) }} {{ $s->bahan?->satuan_default }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="card p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-title-lg">Pesanan Terbaru</h2>
            <a href="{{ route('admin.pesanan.index') }}" class="font-label text-label-md text-primary-text hover:underline">Semua Pesanan</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Ambil</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $p)
                        <tr>
                            <td class="font-semibold">{{ $p->kode_pesanan }}</td>
                            <td>{{ $p->user?->name }}</td>
                            <td>{{ tgl($p->tanggal_ambil) }}</td>
                            <td><span class="badge {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                            <td>
                                @if($p->transaksi)
                                    <span class="badge {{ $p->transaksi->status_badge }}">{{ $p->transaksi->status_label }}</span>
                                @endif
                            </td>
                            <td class="num font-semibold">{{ rupiah($p->total) }}</td>
                            <td><a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Belum ada pesanan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
