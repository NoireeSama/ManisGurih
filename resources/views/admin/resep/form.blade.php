@extends('layouts.admin')
@section('title', $resep->exists ? 'Edit Resep' : 'Buat Resep')
@section('page-title', $resep->exists ? 'Edit Resep' : 'Buat Resep')

@section('content')
    @php $items = old('komposisi', $resep->exists ? $resep->detail->map(fn($d) => ['id_bahan' => $d->id_bahan, 'jumlah' => $d->jumlah])->all() : [['id_bahan' => '', 'jumlah' => 1]]); @endphp

    <form method="POST" action="{{ $resep->exists ? route('admin.resep.update', $resep) : route('admin.resep.store') }}" class="card p-6 max-w-3xl flex flex-col gap-5" data-repeater data-start-index="{{ count($items) }}">
        @csrf
        @if($resep->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="field sm:col-span-2">
                <label for="nama_resep">Nama Resep</label>
                <input id="nama_resep" type="text" name="nama_resep" value="{{ old('nama_resep', $resep->nama_resep) }}" class="input" required>
            </div>
            <div class="field">
                <label for="hasil_per_resep">Hasil per 1x Resep (pcs)</label>
                <input id="hasil_per_resep" type="number" min="1" name="hasil_per_resep" value="{{ old('hasil_per_resep', $resep->hasil_per_resep ?? 1) }}" class="input" required>
            </div>
        </div>

        <div class="field">
            <label for="keterangan">Keterangan / Instruksi</label>
            <input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan', $resep->keterangan) }}" class="input">
        </div>

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-md">Komposisi Bahan Baku</h2>
                <button type="button" data-repeater-add class="btn btn-outline btn-sm">+ Tambah Bahan</button>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Jumlah (sesuai satuan bahan)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody data-repeater-list>
                        @foreach($items as $i => $row)
                            <tr data-repeater-row>
                                <td>
                                    <select name="komposisi[{{ $i }}][id_bahan]" class="select" required>
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($bahan as $b)
                                            <option value="{{ $b->id_bahan }}" @selected(($row['id_bahan'] ?? '') == $b->id_bahan)>{{ $b->nama_bahan }} ({{ $b->satuan_default }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" min="0.01" name="komposisi[{{ $i }}][jumlah]" value="{{ $row['jumlah'] ?? 1 }}" class="input w-36" required></td>
                                <td><button type="button" data-repeater-remove class="btn btn-danger btn-sm">&times;</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <template data-repeater-template>
                <tr data-repeater-row>
                    <td>
                        <select name="komposisi[__INDEX__][id_bahan]" class="select" required>
                            <option value="">-- Pilih Bahan --</option>
                            @foreach($bahan as $b)
                                <option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }} ({{ $b->satuan_default }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" step="0.01" min="0.01" name="komposisi[__INDEX__][jumlah]" value="1" class="input w-36" required></td>
                    <td><button type="button" data-repeater-remove class="btn btn-danger btn-sm">&times;</button></td>
                </tr>
            </template>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Simpan Resep</button>
            <a href="{{ route('admin.resep.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
@endsection
