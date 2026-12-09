@extends('layouts.admin')
@section('title', 'Notifikasi Admin')
@section('page-title', 'Notifikasi')

@section('content')
    <div class="flex justify-between items-center">
        <p class="font-body text-body-md text-on-surface-variant">Notifikasi pesanan baru, pembayaran masuk, dan peringatan stok minimum.</p>
        <form method="POST" action="{{ route('admin.notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Tandai Semua Dibaca</button>
        </form>
    </div>

    @if($notifikasi->isEmpty())
        <x-empty-state icon="notifications_none" title="Belum ada notifikasi" />
    @else
        <div class="flex flex-col gap-3">
            @foreach($notifikasi as $n)
                <div class="card p-5 flex items-start justify-between gap-4 {{ $n->sudah_dibaca ? 'opacity-80' : 'border-primary bg-primary-container/25' }}">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            @if(! $n->sudah_dibaca)<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>@endif
                            <p class="font-title text-title-sm">{{ $n->judul ?: 'Notifikasi Sistem' }}</p>
                            <span class="text-body-sm text-on-surface-variant">&bull; {{ tgl($n->waktu_kirim, 'd M Y H:i') }}</span>
                        </div>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $n->pesan }}</p>
                        @if($n->pesanan)
                            <a href="{{ route('admin.pesanan.show', $n->pesanan) }}" class="font-label text-label-md text-primary-text hover:underline mt-1">
                                Buka Pesanan {{ $n->pesanan->kode_pesanan }}
                            </a>
                        @endif
                    </div>
                    @if(! $n->sudah_dibaca)
                        <form method="POST" action="{{ route('admin.notifikasi.baca', $n) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">Tandai Dibaca</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        <div>{{ $notifikasi->links() }}</div>
    @endif
@endsection
