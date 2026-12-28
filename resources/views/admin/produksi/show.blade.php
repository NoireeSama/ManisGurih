@extends('layouts.admin')
@section('title', 'Produksi #' . $produksi->id_produksi)
@section('page-title', 'Detail Produksi #' . $produksi->id_produksi)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.produksi.index') }}"
               class="font-label text-label-md text-primary-text hover:underline">&larr; Kembali
            </a>
            <p class="font-body text-body-md text-on-surface-variant mt-1">
                Periode: <strong>{{ $produksi->periodePo?->nama }}</strong>
                &bull; Tanggal: {{ tgl($produksi->tanggal_produksi) }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge {{ $produksi->status_produksi === 'selesai' ? 'badge-success' :
                                 ($produksi->status_produksi === 'berjalan' ? 'badge-pink' : 'badge-warning') }}">
               Status: {{ ucfirst($produksi->status_produksi) }}
            </span>

            @if($produksi->status_produksi === \App\Models\Produksi::RENCANA)
                <form method="POST" action="{{ route('admin.produksi.mulai', $produksi) }}"
                      data-confirm="Mulai produksi dan potong stok bahan baku sekarang?">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Mulai Produksi &amp; Potong Bahan</button>
                </form>
            @elseif($produksi->status_produksi === \App\Models\Produksi::BERJALAN)
                <form method="POST" action="{{ route('admin.produksi.selesai', $produksi) }}"
                      data-confirm="Tandai produksi selesai dan pesanan siap diambil?">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Selesaikan Produksi</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-5 card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Rekap Pesanan Pre-Order Terbayar</h2>
            @forelse($produkList as $row)
                <div class="flex justify-between py-2 border-b border-outline-variant last:border-0">
                    <div>
                        <p class="font-title text-title-sm">{{ $row['produk']?->nama_produk }}</p>
                        <p class="text-body-sm text-on-surface-variant">
                            {{ $row['produk']?->resep ? 'Resep: ' . $row['produk']->resep->nama_resep : 'Belum ada resep' }}
                        </p>
                    </div>
                    <span class="font-headline text-title-md tabular-nums">{{ $row['jumlah'] }} pcs</span>
                </div>
            @empty
                <p class="text-body-md text-on-surface-variant">
                    Belum ada pesanan Pre-Order yang dibayar pada periode ini.
                </p>
            @endforelse
        </section>

        <section class="lg:col-span-7 card p-6 flex flex-col gap-4">
            <h2 class="font-headline text-title-lg">Kalkulasi Kebutuhan Bahan Baku</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th class="num">Dibutuhkan</th>
                            <th class="num">Stok Tersedia</th>
                            <th class="num">Kurang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kebutuhan as $k)
                            <tr>
                                <td class="font-title text-title-sm">{{ $k['bahan']->nama_bahan }}</td>
                                <td class="num">{{ angka($k['dibutuhkan']) }} {{ $k['bahan']->satuan_default }}</td>
                                <td class="num">{{ angka($k['tersedia']) }} {{ $k['bahan']->satuan_default }}</td>
                                <td class="num text-error-text font-semibold">
                                    {{ $k['kurang'] > 0 ? angka($k['kurang']) . ' ' . $k['bahan']->satuan_default : '-' }}
                                </td>
                                <td><span class="badge {{ $k['cukup'] ? 'badge-success' : 'badge-error' }}">
                                    {{ $k['cukup'] ? 'Cukup' : 'Kurang' }}
                                </span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-on-surface-variant py-6">
                                Tidak ada kebutuhan bahan yang dapat dihitung.
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @if($produksi->penggunaan->isNotEmpty())
        <section class="card p-6 flex flex-col gap-3">
            <h2 class="font-headline text-title-lg">Penggunaan Bahan Tercatat</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Bahan</th><th class="num">Jumlah Dipakai</th><th>Waktu</th></tr></thead>
                    <tbody>
                        @foreach($produksi->penggunaan as $pg)
                            <tr>
                                <td>{{ $pg->bahan?->nama_bahan }}</td>
                                <td class="num font-semibold">
                                    {{ angka($pg->jumlah_dipakai) }} {{ $pg->bahan?->satuan_default }}
                                </td>
                                <td>{{ tgl($pg->waktu, 'd M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
