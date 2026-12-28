@extends('layouts.admin')
@section('title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')
@section('page-title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')
    <div class="card p-6 max-w-2xl">
        <form method="POST"
              action="{{ $supplier->exists ? route('admin.supplier.update', $supplier) : route('admin.supplier.store') }}"
              class="flex flex-col gap-4">
            @csrf
            @if($supplier->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama_supplier">Nama Supplier</label>
                <input id="nama_supplier" type="text" name="nama_supplier"
                       value="{{ old('nama_supplier', $supplier->nama_supplier) }}" class="input" required>
            </div>
            <div class="field">
                <label for="no_hp">No. HP</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $supplier->no_hp) }}" class="input">
            </div>
            <div class="field">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="textarea">
                    {{ old('alamat', $supplier->alamat) }}
                </textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.supplier.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
