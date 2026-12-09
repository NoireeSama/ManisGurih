@props(['icon' => 'inventory_2', 'title', 'subtitle' => null])

<div class="card p-10 text-center flex flex-col items-center gap-3">
    <span class="w-14 h-14 rounded-full bg-surface-container text-on-surface-variant inline-flex items-center justify-center">
        <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
    </span>
    <p class="font-title text-title-md text-on-surface">{{ $title }}</p>
    @if($subtitle)
        <p class="font-body text-body-md text-on-surface-variant max-w-md">{{ $subtitle }}</p>
    @endif
    {{ $slot }}
</div>
