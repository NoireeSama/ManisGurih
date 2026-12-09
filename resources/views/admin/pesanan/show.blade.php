@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan)
@section('page-title', 'Detail Pesanan ' . $pesanan->kode_pesanan)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
        <div class="flex items-center gap-2">
            <span class="badge {{ $pesanan->status_badge }}">{{ $pesanan->status_label }}</span>
            @if($pesanan->transaksi)
                <span class="badge {{ $pesanan->transaksi->status_badge }}">Bayar: {{ $pesanan->transaksi->status_label }}</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 flex flex-col gap-6">
            <section class="card p-6 flex flex-col gap-3">
                <h2 class="font-headline text-title-lg">Informasi Pelanggan</h2>
                <p><strong>Nama:</strong> {{ $pesanan->user?->name }}</p>
                <p><strong>No. HP:</strong> {{ $pesanan->user?->phone ?: '-' }}</p>
                <p><strong>Alamat:</strong> {{ $pesanan->user?->address ?: '-' }}</p>
                <p><strong>Tanggal Ambil:</strong> {{ tgl($pesanan->tanggal_ambil) }}</p>
                @if($pesanan->catatan)<p><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>@endif
            </section>

            <section class="card p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg">Item Pesanan</h2>
                <div class="divide-y divide-outline-variant">
                    @foreach($pesanan->detail as $d)
                        <div class="py-3 flex justify-between gap-3">
                            <div>
                                <p class="font-title text-title-sm">{{ $d->nama_produk }}</p>
                                <p class="text-body-sm text-on-surface-variant">{{ $d->jumlah }} &times; {{ rupiah($d->harga_satuan) }} ({{ $d->jenis_penjualan === 'po' ? 'Pre-Order' : 'Ready Stock' }})</p>
                            </div>
                            <p class="font-semibold tabular-nums">{{ rupiah($d->subtotal) }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-outline-variant flex justify-between">
                    <span class="font-title text-title-md">Total</span>
                    <span class="font-headline text-headline-sm text-primary-text tabular-nums">{{ rupiah($pesanan->total) }}</span>
                </div>
            </section>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-6">
            <section class="card p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg">Perbarui Status Pesanan</h2>
                @php $opsi = $pesanan->transisiTersedia(); @endphp
                @if(empty($opsi))
                    <p class="font-body text-body-md text-on-surface-variant">Tidak ada perubahan status yang tersedia untuk status saat ini ({{ $pesanan->status_label }}).</p>
                @else
                    <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="flex flex-col gap-4">
                        @csrf
                        <div class="field">
                            <label for="status">Status Berikutnya</label>
                            <select id="status" name="status" class="select" required>
                                @foreach($opsi as $kode)
                                    <option value="{{ $kode }}">{{ \App\Models\Pesanan::LABEL[$kode] ?? $kode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="keterangan">Keterangan (opsional)</label>
                            <input id="keterangan" type="text" name="keterangan" placeholder="Catatan perubahan status" class="input">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </form>
                @endif
            </section>

            <section class="card p-6 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg">Riwayat Status</h2>
                <ol class="flex flex-col gap-3 border-l-2 border-primary-container pl-4">
                    @foreach($pesanan->riwayatStatus as $r)
                        <li>
                            <p class="font-title text-title-sm">{{ $r->status_label }}</p>
                            <p class="text-body-sm text-on-surface-variant">{{ $r->keterangan }}</p>
                            <p class="text-label-sm text-outline">{{ tgl($r->waktu, 'd M Y H:i') }} WIB</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
@endsection
