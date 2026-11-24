@props(['variant'])

@php
    $productUrl = route('products.show', [
        'product' => $variant->product->slug,
        'variant' => $variant->id,
    ]);

    $image = $variant->variant_image
        ? (str_starts_with($variant->variant_image, 'variants/')
            ? Storage::url($variant->variant_image)
            : asset($variant->variant_image))
        : null;
@endphp

<article
    {{ $attributes->class([
        'group flex h-full min-w-0 flex-col overflow-hidden',
        'rounded-2xl border border-floofers-pink/40 bg-white',
        'shadow-sm transition-all duration-300',
        'hover:border-floofers-pink hover:shadow-lg',
        'hover:shadow-pink-200/30',
    ]) }}>

    {{-- PRODUCT IMAGE --}}
    <a href="{{ $productUrl }}" class="flex aspect-square items-center justify-center overflow-hidden p-3 lg:p-5">

        @if ($image)
            <img src="{{ $image }}"
                alt="{{ $variant->product->product_name }} - {{ $variant->colour?->colour_name ?? 'Standard' }}"
                loading="lazy"
                class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105">
        @endif

    </a>

    {{-- PRODUCT INFORMATION --}}
    <div class="flex flex-1 flex-col p-3 text-center lg:p-5">

        <h2 class="mb-2 font-kalam text-base font-bold leading-tight text-floofers-dark sm:text-xl lg:text-2xl">

            <a href="{{ $productUrl }}" class="transition-colors hover:text-floofers-pink">

                {{ $variant->product->product_name }}

            </a>

        </h2>

        {{-- COLOUR --}}
        <div class="mb-3 flex items-center justify-center gap-2">

            @if ($variant->colour)
                <span class="h-3 w-3 shrink-0 rounded-full border border-gray-200"
                    style="background-color: {{ $variant->colour->colour }}">
                </span>
            @endif

            <span class="text-xs text-gray-600 sm:text-sm">
                {{ $variant->colour?->colour_name ?? 'Standard' }}
            </span>

        </div>

        {{-- PRICE --}}
        <p class="mb-4 text-lg font-bold text-floofers-pink lg:text-xl">
            £{{ number_format($variant->price, 2) }}
        </p>

        {{-- BUTTON --}}
        <div class="mt-auto">

            <x-floofers-button :href="$productUrl" size="sm" class="w-full">

                VIEW PRODUCT

            </x-floofers-button>

        </div>

    </div>

</article>
