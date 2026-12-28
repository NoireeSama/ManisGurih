@extends('layouts.admin')
@section('title', $bahan->exists ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')
@section('page-title', $bahan->exists ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')

@section('content')
    <div class="card p-6 max-w-2xl">
        <form method="POST"
              action="{{ $bahan->exists ? route('admin.bahan.update', $bahan) : route('admin.bahan.store') }}"
              class="flex flex-col gap-4">
            @csrf
            @if($bahan->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama_bahan">Nama Bahan Baku</label>
                <input id="nama_bahan"
                       type="text"
                       name="nama_bahan"
                       value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                       class="input" required
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="satuan_default">Satuan</label>
                    <select id="satuan_default" name="satuan_default" class="select" required>
                        @foreach(\App\Models\BahanBaku::SATUAN as $s)
                            <option value="{{ $s }}"
                                @selected(old('satuan_default', $bahan->satuan_default) === $s)>{{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="stok_minimum">Batas Stok Minimum</label>
                    <input id="stok_minimum"
                           type="number"
                           step="0.01"
                           min="0"
                           name="stok_minimum"
                           value="{{ old('stok_minimum', $bahan->stok?->stok_minimum ?? 0) }}"
                           class="input"
                           required
                    >
                </div>
            </div>

            @if(! $bahan->exists)
                <div class="field">
                    <label for="stok_awal">Stok Awal</label>
                    <input id="stok_awal"
                           type="number"
                           step="0.01"
                           min="0"
                           name="stok_awal"
                           value="{{ old('stok_awal', 0) }}"
                           class="input" required>
                </div>
            @endif

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.bahan.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
