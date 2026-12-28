@extends('layouts.admin')
@section('title', 'Riwayat Stok ' . $bahan->nama_bahan)
@section('page-title', 'Riwayat Stok: ' . $bahan->nama_bahan)

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Satuan: {{ $bahan->satuan_default }}</p>
        <a href="{{ route('admin.bahan.index') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th class="num">Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $r)
                        <tr>
                            <td>{{ tgl($r->waktu, 'd M Y H:i') }}</td>
                            <td><span class="badge {{ $r->jenis_perubahan === 'masuk' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($r->jenis_perubahan) }}</span></td>
                            <td class="num font-semibold">{{ angka($r->jumlah) }} {{ $bahan->satuan_default }}</td>
                            <td>{{ $r->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-on-surface-variant py-6">Belum ada riwayat perubahan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $riwayat->links() }}</div>
    </div>
@endsection
