@extends('layouts.customer')
@section('title', 'Notifikasi')

@section('content')
<main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-10 flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Notifikasi Saya</h1>
            <p class="font-body text-body-md text-on-surface-variant">Pembaruan status pesanan, pembayaran, dan jadwal siap diambil.</p>
        </div>
        <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Tandai Semua Dibaca</button>
        </form>
    </div>

    @if($notifikasi->isEmpty())
        <x-empty-state icon="notifications_none" title="Belum ada notifikasi" subtitle="Anda akan menerima pemberitahuan di sini saat status pesanan berubah." />
    @else
        <div class="flex flex-col gap-3">
            @foreach($notifikasi as $n)
                <div class="card p-5 flex items-start justify-between gap-4 {{ $n->sudah_dibaca ? 'opacity-80' : 'border-primary bg-primary-container/25' }}">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            @if(! $n->sudah_dibaca)<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>@endif
                            <p class="font-title text-title-sm">{{ $n->judul ?: 'Pembaruan Pesanan' }}</p>
                            <span class="font-body text-body-sm text-on-surface-variant">&bull; {{ tgl($n->waktu_kirim, 'd M Y H:i') }}</span>
                        </div>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $n->pesan }}</p>
                        @if($n->pesanan)
                            <a href="{{ route('pesanan.show', $n->pesanan->kode_pesanan) }}" class="font-label text-label-md text-primary-text hover:underline mt-1">
                                Lihat Pesanan {{ $n->pesanan->kode_pesanan }}
                            </a>
                        @endif
                    </div>

                    @if(! $n->sudah_dibaca)
                        <form method="POST" action="{{ route('notifikasi.baca', $n) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">Tandai Dibaca</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        <div>{{ $notifikasi->links() }}</div>
    @endif
</main>
@endsection
