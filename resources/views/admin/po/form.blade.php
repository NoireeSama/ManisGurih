@extends('layouts.admin')
@section('title', $po->exists ? 'Edit Periode PO' : 'Buat Periode PO')
@section('page-title', $po->exists ? 'Edit Periode PO' : 'Buat Periode PO')

@section('content')
    <div class="card p-6 max-w-2xl">
        <form method="POST" action="{{ $po->exists ? route('admin.po.update', $po) : route('admin.po.store') }}" class="flex flex-col gap-4">
            @csrf
            @if($po->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama">Nama Periode</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama', $po->nama) }}" placeholder="Contoh: Batch PO Akhir Pekan #1" class="input" required>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="tanggal_buka">Tanggal Buka</label>
                    <input id="tanggal_buka" type="date" name="tanggal_buka" value="{{ old('tanggal_buka', optional($po->tanggal_buka)->toDateString()) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="tanggal_tutup">Tanggal Tutup</label>
                    <input id="tanggal_tutup" type="date" name="tanggal_tutup" value="{{ old('tanggal_tutup', optional($po->tanggal_tutup)->toDateString()) }}" class="input" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="field">
                    <label for="kuota">Kuota Maksimal (Pesanan)</label>
                    <input id="kuota" type="number" name="kuota" min="1" value="{{ old('kuota', $po->kuota) }}" class="input" required>
                </div>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="select" required>
                        <option value="buka" @selected(old('status', $po->status) === 'buka')>Buka</option>
                        <option value="tutup" @selected(old('status', $po->status) === 'tutup')>Tutup</option>
                        <option value="selesai" @selected(old('status', $po->status) === 'selesai')>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.po.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
