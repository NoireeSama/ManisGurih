@extends('layouts.admin')
@section('title', 'Rencana Produksi Baru')
@section('page-title', 'Buat Rencana Produksi')

@section('content')
    <div class="card p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.produksi.store') }}" class="flex flex-col gap-4">
            @csrf
            <div class="field">
                <label for="id_po">Periode Pre-Order</label>
                <select id="id_po" name="id_po" class="select" required>
                    <option value="">-- Pilih Periode PO --</option>
                    @foreach($periode as $po)
                        <option value="{{ $po->id_po }}">
                            {{ $po->nama ?: 'PO #' . $po->id_po }}
                            ({{ tgl($po->tanggal_buka) }} - {{ tgl($po->tanggal_tutup) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="tanggal_produksi">Tanggal Pelaksanaan Produksi</label>
                <input id="tanggal_produksi" type="date" name="tanggal_produksi"
                       value="{{ old('tanggal_produksi', now()->toDateString()) }}" class="input" required>
            </div>

            <div class="field">
                <label for="catatan">Catatan (opsional)</label>
                <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" class="input">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Buat &amp; Hitung Kebutuhan Bahan</button>
                <a href="{{ route('admin.produksi.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
