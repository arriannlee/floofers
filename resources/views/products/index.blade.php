@extends('layouts.app')

@section('title', 'Shop | Floofers')

@section('content')

    <section class="relative overflow-clip bg-floofers-surface">
        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">

            <div class="absolute -left-20 top-16 h-72 w-72
                rounded-full bg-floofers-pink/20 blur-3xl">
            </div>

            <div class="absolute -right-20 top-1/3 h-80 w-80
                rounded-full bg-cyan-400/25 blur-3xl">
            </div>

            <div class="absolute right-1/4 top-16 h-32 w-32
                rounded-full bg-fuchsia-300/30 blur-2xl">
            </div>

            <div class="absolute -left-20 bottom-20 h-80 w-80
                rounded-full bg-cyan-400/20 blur-3xl">
            </div>

        </div>

        {{-- PAGE CONTENT --}}
        <div
            class="relative z-10 mx-auto max-w-7xl
            px-4 pt-28 pb-12
            sm:px-6 sm:pt-32
            lg:pt-40 lg:pb-16">

            {{-- PAGE HEADING --}}
            <div class="mb-8 text-center lg:mb-12">

                <h1 class="font-kalam text-4xl font-bold
                    text-floofers-dark sm:text-5xl">

                    Shop <span class="text-floofers-pink">Floofers</span>

                </h1>

                <p class="mx-auto mt-3 max-w-xl font-inter
                    text-sm text-floofers-dark sm:text-lg">

                    A little colour. A lot of personality.
                    Find your pup's perfect shade.

                </p>

            </div>

            {{-- SIDEBAR AND CATALOGUE --}}
            <div class="grid grid-cols-1 items-start gap-6
                lg:grid-cols-[240px_minmax(0,1fr)] lg:gap-8">

                {{-- FILTER SIDEBAR --}}
                <aside x-data="{ filtersOpen: false }" class="min-w-0 lg:sticky lg:top-28 lg:self-start">

                    {{-- MOBILE FILTER TOGGLE --}}
                    <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()"
                        aria-controls="shop-filters"
                        class="flex w-full cursor-pointer items-center
                        justify-between rounded-xl
                        border border-floofers-pink bg-white
                        px-4 py-3 font-semibold
                        text-floofers-pink lg:hidden">

                        <span class="flex items-center gap-3">

                            <i class="fa-solid fa-sliders" aria-hidden="true"></i>

                            Filter Products

                            @if (request()->filled('type') || request()->filled('colour'))
                                <span
                                    class="flex h-6 w-6 items-center
                                    justify-center rounded-full
                                    bg-floofers-pink text-xs text-white">

                                    {{ (int) request()->filled('type') + (int) request()->filled('colour') }}

                                </span>
                            @endif

                        </span>

                        <i class="fa-solid fa-chevron-down
                            transition-transform duration-200"
                            :class="{ 'rotate-180': filtersOpen }" aria-hidden="true"></i>

                    </button>

                    {{-- FILTER CONTENT --}}
                    <div id="shop-filters" :class="filtersOpen ? 'block' : 'hidden'"
                        class="mt-3 space-y-8 rounded-2xl
                        border border-floofers-pink/40
                        bg-white p-5 shadow-sm
                        lg:mt-0 lg:block lg:p-6">

                        {{-- DESKTOP FILTER HEADING --}}
                        <div
                            class="hidden items-center gap-3
                            border-b border-pink-100 pb-5 lg:flex">

                            <i class="fa-solid fa-sliders
                                text-floofers-pink"
                                aria-hidden="true"></i>

                            <h2 class="font-inter font-semibold
                                text-floofers-dark">

                                Filter Products

                            </h2>

                        </div>

                        {{-- PRODUCT FILTER --}}
                        <div>

                            <h2
                                class="mb-4 font-kalam text-2xl
                                font-bold text-floofers-dark">

                                Products

                            </h2>

                            <div class="flex flex-col gap-2">

                                {{-- ALL PRODUCTS --}}
                                <a href="{{ route(
                                    'products.index',
                                    array_filter([
                                        'colour' => request('colour'),
                                    ]),
                                ) }}"
                                    class="rounded-lg px-3 py-2
                                    text-sm transition-colors
                                    {{ !request()->filled('type')
                                        ? 'bg-pink-50 font-bold text-floofers-pink'
                                        : 'text-gray-700 hover:bg-pink-50 hover:text-floofers-pink' }}">

                                    All Products

                                </a>

                                {{-- PRODUCT TYPES --}}
                                @foreach ($productTypes as $productType)
                                    <a href="{{ route(
                                        'products.index',
                                        array_filter([
                                            'type' => $productType->id,
                                            'colour' => request('colour'),
                                        ]),
                                    ) }}"
                                        class="rounded-lg px-3 py-2
                                        text-sm transition-colors
                                        {{ request()->integer('type') === $productType->id
                                            ? 'bg-pink-50 font-bold text-floofers-pink'
                                            : 'text-gray-700 hover:bg-pink-50 hover:text-floofers-pink' }}">

                                        {{ $productType->type_name }}

                                    </a>
                                @endforeach

                            </div>

                        </div>

                        {{-- COLOUR FILTER --}}
                        <div class="border-t border-pink-100 pt-6">

                            <h2
                                class="mb-4 font-kalam text-2xl
                                font-bold text-floofers-dark">

                                Colours

                            </h2>

                            <div class="grid w-fit grid-cols-4 gap-3">

                                @foreach ($colours as $colour)
                                    <a href="{{ route(
                                        'products.index',
                                        array_filter([
                                            'type' => request('type'),
                                            'colour' => $colour->id,
                                        ]),
                                    ) }}"
                                        title="{{ $colour->colour_name }}" aria-label="Filter by {{ $colour->colour_name }}"
                                        @if (request()->integer('colour') === $colour->id) aria-current="true" @endif
                                        class="h-9 w-9 rounded-full
                                        border-[3px] border-white
                                        outline outline-1 outline-gray-200
                                        transition-all duration-200
                                        {{ request()->integer('colour') === $colour->id
                                            ? 'ring-2 ring-pink-500 ring-offset-2'
                                            : 'hover:ring-2 hover:ring-pink-200' }}"
                                        style="background-color: {{ $colour->colour }}">

                                    </a>
                                @endforeach

                            </div>

                            {{-- CLEAR COLOUR FILTER --}}
                            @if (request()->filled('colour'))
                                <a href="{{ route(
                                    'products.index',
                                    array_filter([
                                        'type' => request('type'),
                                    ]),
                                ) }}"
                                    class="mt-5 inline-block text-sm
                                    text-gray-500 transition-colors
                                    hover:text-floofers-pink">

                                    Clear colour

                                </a>
                            @endif

                        </div>

                        {{-- CLEAR ALL FILTERS --}}
                        @if (request()->filled('type') || request()->filled('colour'))
                            <div class="border-t border-pink-100 pt-5">

                                <a href="{{ route('products.index') }}"
                                    class="block rounded-lg border
                                    border-floofers-pink px-3 py-2.5
                                    text-center text-sm font-semibold
                                    text-floofers-pink transition-colors
                                    hover:bg-floofers-pink hover:text-white">

                                    Clear All Filters

                                </a>

                            </div>
                        @endif

                    </div>

                </aside>

                {{-- PRODUCT CATALOGUE --}}
                <div class="min-w-0">

                    {{-- PRODUCT COUNT --}}
                    {{-- <div class="mb-4 flex items-center justify-between
                        lg:mb-5">

                        <p class="font-inter text-sm font-medium
                            text-gray-600">

                            Showing {{ $variants->total() }}
                            {{ $variants->total() === 1 ? 'product' : 'products' }}

                        </p>

                    </div> --}}

                    @if ($variants->isEmpty())

                        {{-- EMPTY FILTER RESULTS --}}
                        <div
                            class="rounded-2xl border
                            border-floofers-pink/30 bg-white
                            px-6 py-12 text-center lg:py-16">

                            <i class="fa-solid fa-paw mb-5
                                text-4xl text-floofers-pink"
                                aria-hidden="true"></i>

                            <p
                                class="mb-3 font-kalam text-3xl
                                font-bold text-floofers-dark">

                                No matching products!

                            </p>

                            <p class="mb-6 text-gray-600">

                                Try choosing another product or colour.

                            </p>

                            <x-floofers-button :href="route('products.index')">

                                VIEW ALL PRODUCTS

                            </x-floofers-button>

                        </div>
                    @else
                        {{-- PRODUCT GRID --}}
                        <div class="grid grid-cols-2 gap-3
                            sm:gap-5 lg:grid-cols-3 lg:gap-6">

                            @foreach ($variants->getCollection()->shuffle() as $variant)
                                {{-- PRODUCT CARD --}}
                                <a href="{{ route('products.show', [
                                    'product' => $variant->product->slug,
                                    'variant' => $variant->id,
                                ]) }}"
                                    class="group flex min-w-0 flex-col
                                    overflow-hidden rounded-2xl
                                    border border-floofers-pink/40
                                    bg-white shadow-sm
                                    transition-all duration-300
                                    hover:border-floofers-pink
                                    hover:shadow-lg hover:shadow-pink-200/50
                                    motion-safe:hover:-translate-y-1">

                                    {{-- PRODUCT IMAGE --}}
                                    <div
                                        class="flex aspect-square w-full
                                        items-center justify-center
                                        overflow-hidden bg-white
                                        p-3 sm:p-4 lg:p-5">

                                        @if ($variant->variant_image)
                                            <img src="{{ str_starts_with($variant->variant_image, 'variants/')
                                                ? Storage::url($variant->variant_image)
                                                : asset($variant->variant_image) }}"
                                                alt="{{ $variant->product->product_name }} - {{ $variant->colour?->colour_name ?? 'Standard' }}"
                                                loading="lazy"
                                                class="h-full w-full object-contain
                                                transition-transform duration-300
                                                motion-safe:group-hover:scale-105">
                                        @endif

                                    </div>

                                    {{-- PRODUCT DETAILS --}}
                                    <div
                                        class="flex flex-1 flex-col
                                        border-t border-pink-100
                                        p-3 text-center
                                        sm:p-4 lg:p-5">

                                        {{-- PRODUCT NAME --}}
                                        <h2
                                            class="mb-2 font-kalam
                                            text-base font-bold leading-tight
                                            text-floofers-dark
                                            sm:text-xl lg:text-2xl">

                                            {{ $variant->product->product_name }}

                                        </h2>

                                        {{-- COLOUR --}}
                                        <div
                                            class="mb-3 flex flex-wrap
                                            items-center justify-center gap-2">

                                            @if ($variant->colour)
                                                <span
                                                    class="h-3 w-3 shrink-0
                                                    rounded-full border
                                                    border-gray-200"
                                                    style="background-color: {{ $variant->colour->colour }}"
                                                    aria-hidden="true">
                                                </span>
                                            @endif

                                            <p
                                                class="text-xs text-gray-600
                                                sm:text-sm lg:text-base">

                                                {{ $variant->colour?->colour_name ?? 'Standard' }}

                                            </p>

                                        </div>

                                        {{-- PRICE AND BUTTON --}}
                                        <div class="mt-auto">

                                            <p
                                                class="font-inter text-lg
                                                font-bold text-floofers-pink
                                                lg:text-xl">

                                                £{{ number_format($variant->price, 2) }}

                                            </p>

                                            {{-- VIEW PRODUCT --}}
                                            <span
                                                class="mt-3 flex min-h-10
                                                w-full items-center
                                                justify-center rounded-xl
                                                bg-floofers-pink
                                                px-2 py-2.5 text-center
                                                font-kalam text-sm font-bold
                                                text-white transition-colors
                                                group-hover:bg-pink-700
                                                sm:text-base lg:mt-4 lg:py-3">

                                                VIEW PRODUCT

                                            </span>

                                        </div>

                                    </div>

                                </a>
                            @endforeach

                        </div>

                        {{-- PAGINATION --}}
                        <div class="mt-8 lg:mt-12">

                            {{ $variants->withQueryString()->links() }}

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>

@endsection
