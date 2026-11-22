@props([
    'href' => '#',
    'variant' => 'primary',
])

@php
    $styles = match ($variant) {
        'secondary' => 'border-2 border-floofers-pink bg-pink-50 text-floofers-pink hover:bg-pink-100',
        default => 'bg-floofers-pink text-white hover:bg-pink-600',
    };
@endphp

<a href="{{ $href }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center rounded-xl px-8 py-4 font-kalam text-xl font-bold leading-none transition-colors',
        $styles,
    ]) }}>
    <span class="relative top-[2px]">{{ $slot }}</span>
</a>
