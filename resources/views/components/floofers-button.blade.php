@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'lg',
    'type' => 'button',
])

@php
    $styles = match ($variant) {
        'secondary' => 'border-2 border-floofers-pink bg-pink-50 text-floofers-pink hover:bg-pink-100',
        default => 'bg-floofers-pink text-white hover:bg-pink-600',
    };

    $sizes = match ($size) {
        'sm' => 'px-3 py-3 text-sm',
        'md' => 'px-6 py-3 text-lg',
        default => 'px-8 py-4 text-xl',
    };

    $classes = [
        'inline-flex items-center justify-center rounded-xl font-kalam font-bold leading-none transition-colors text-center cursor-pointer',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        $styles,
        $sizes,
    ];
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        <span class="relative top-[2px]">
            {{ $slot }}
        </span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        <span class="relative top-[2px]">
            {{ $slot }}
        </span>
    </button>
@endif
