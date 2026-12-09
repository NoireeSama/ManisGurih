@props(['label', 'value', 'icon' => 'analytics', 'tone' => 'primary'])

@php
    $tones = [
        'primary' => 'bg-primary-container text-primary-text',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'pink' => 'bg-tertiary-container text-on-tertiary-container',
    ];
    $cls = $tones[$tone] ?? $tones['primary'];
@endphp

<div class="card p-5 flex items-center justify-between gap-4">
    <div>
        <p class="font-label text-label-md text-on-surface-variant">{{ $label }}</p>
        <p class="font-headline text-headline-sm text-on-surface tabular-nums mt-1">{{ $value }}</p>
    </div>
    <span class="w-11 h-11 rounded-2xl {{ $cls }} inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined">{{ $icon }}</span>
    </span>
</div>
