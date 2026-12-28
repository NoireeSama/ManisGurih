@extends('layouts.admin')
@section('title', 'Supplier')
@section('page-title', 'Data Supplier')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Daftar pemasok bahan baku Bakery Manis Gurih.</p>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-primary btn-sm">+ Tambah Supplier</a>
    </div>

    <div class="card p-4">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th class="num">Transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplier as $s)
                        <tr>
                            <td class="font-title text-title-sm">{{ $s->nama_supplier }}</td>
                            <td>{{ $s->no_hp ?: '-' }}</td>
                            <td>{{ $s->alamat ?: '-' }}</td>
                            <td class="num">{{ $s->pembelian_count }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.supplier.edit', $s) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.supplier.destroy', $s) }}"
                                          data-confirm="Hapus supplier ini?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $supplier->links() }}</div>
    </div>
@endsection
