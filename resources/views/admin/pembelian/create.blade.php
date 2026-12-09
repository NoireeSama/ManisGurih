@extends('layouts.admin')
@section('title', 'Catat Pembelian Bahan')
@section('page-title', 'Catat Pembelian Bahan')

@section('content')
    <form method="POST" action="{{ route('admin.pembelian.store') }}" class="card p-6 flex flex-col gap-6" data-repeater data-start-index="1">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="field">
                <label for="id_supplier">Supplier</label>
                <select id="id_supplier" name="id_supplier" class="select" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($supplier as $s)
                        <option value="{{ $s->id_supplier }}" @selected(old('id_supplier') == $s->id_supplier)>{{ $s->nama_supplier }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tanggal">Tanggal Pembelian</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="input" required>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-md">Rincian Bahan yang Dibeli</h2>
                <button type="button" data-repeater-add class="btn btn-outline btn-sm">+ Tambah Baris</button>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan (Rp)</th>
                            <th class="num">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody data-repeater-list>
                        <tr data-repeater-row>
                            <td>
                                <select name="items[0][id_bahan]" class="select" required>
                                    <option value="">-- Pilih Bahan --</option>
                                    @foreach($bahan as $b)
                                        <option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }} ({{ $b->satuan_default }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" step="0.01" min="0.01" name="items[0][jumlah]" value="1" class="input w-28" data-qty required></td>
                            <td><input type="number" step="100" min="0" name="items[0][harga_satuan]" value="0" class="input w-36" data-price required></td>
                            <td class="num font-semibold" data-subtotal>Rp 0</td>
                            <td><button type="button" data-repeater-remove class="btn btn-danger btn-sm">&times;</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <template data-repeater-template>
                <tr data-repeater-row>
                    <td>
                        <select name="items[__INDEX__][id_bahan]" class="select" required>
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($bahan as $b)
                                <option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }} ({{ $b->satuan_default }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" step="0.01" min="0.01" name="items[__INDEX__][jumlah]" value="1" class="input w-28" data-qty required></td>
                    <td><input type="number" step="100" min="0" name="items[__INDEX__][harga_satuan]" value="0" class="input w-36" data-price required></td>
                    <td class="num font-semibold" data-subtotal>Rp 0</td>
                    <td><button type="button" data-repeater-remove class="btn btn-danger btn-sm">&times;</button></td>
                </tr>
            </template>

            <div class="flex justify-end items-center gap-4 pt-3 border-t border-outline-variant">
                <span class="font-title text-title-md">Total Pembelian:</span>
                <span class="font-headline text-headline-sm text-primary-text tabular-nums" data-repeater-total>Rp 0</span>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Simpan Pembelian &amp; Tambah Stok</button>
            <a href="{{ route('admin.pembelian.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
