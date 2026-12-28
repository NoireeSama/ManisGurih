@extends('layouts.admin')
@section('title', 'Bahan Baku & Stok')
@section('page-title', 'Bahan Baku & Stok')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari bahan baku..." class="input w-56">
            <label class="inline-flex items-center gap-2 text-body-md px-3">
                <input type="checkbox" name="menipis" value="1" @checked(request('menipis')) onchange="this.form.submit()"
                       class="rounded border-outline-variant text-primary">
                <span>Hanya stok menipis</span>
            </label>
            <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        </form>
        <a href="{{ route('admin.bahan.create') }}" class="btn btn-primary btn-sm">+ Tambah Bahan Baku</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Satuan</th>
                        <th class="num">Stok Tersedia</th>
                        <th class="num">Stok Minimum</th>
                        <th>Status</th>
                        <th>Penyesuaian Cepat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bahan as $b)
                        @php $stok = $b->stok; @endphp
                        <tr>
                            <td class="font-title text-title-sm">{{ $b->nama_bahan }}</td>
                            <td>{{ $b->satuan_default }}</td>
                            <td class="num font-semibold">{{ angka($stok?->stok_tersedia ?? 0) }}</td>
                            <td class="num">{{ angka($stok?->stok_minimum ?? 0) }}</td>
                            <td>
                                @if($stok?->rendah)
                                    <span class="badge badge-error">Menipis</span>
                                @else
                                    <span class="badge badge-success">Aman</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.bahan.stok', $b) }}"
                                      class="flex items-center gap-1.5">
                                    @csrf
                                    <input type="number" step="0.01" min="0" name="stok_baru"
                                           value="{{ (float) ($stok?->stok_tersedia ?? 0) }}"
                                           class="input w-24 py-1 text-body-sm">
                                    <input type="text" name="keterangan" value="Penyesuaian stok" placeholder="Alasan"
                                           class="input w-32 py-1 text-body-sm" required>
                                    <button type="submit" class="btn btn-outline btn-sm">Set</button>
                                </form>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.bahan.riwayat', $b) }}" class="btn btn-outline btn-sm">Riwayat</a>
                                    <a href="{{ route('admin.bahan.edit', $b) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.bahan.destroy', $b) }}"
                                          data-confirm="Hapus bahan baku ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Belum ada bahan baku.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $bahan->links() }}</div>
    </div>
@endsection
