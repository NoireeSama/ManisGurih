@foreach (['success' => 'alert-success', 'error' => 'alert-error', 'warning' => 'alert-warning', 'info' => 'alert-info'] as $key => $cls)
    @if (session($key))
        <div class="alert {{ $cls }} justify-between" data-flash role="status">
            <span>{{ session($key) }}</span>
            <button type="button" data-dismiss aria-label="Tutup" class="font-bold opacity-70 hover:opacity-100">&times;</button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-error flex-col" role="alert">
        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
        <ul class="list-disc pl-5 text-body-sm">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
