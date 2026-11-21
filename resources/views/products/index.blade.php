@extends('layouts.app')

@section('title', 'Shop | Floofers')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-40 pb-16">

        {{-- PAGE HEADING --}}
        <h1 class="font-['Kalam'] text-4xl font-bold mb-4">
            Shop Floofers 🐾
        </h1>

        {{-- PAGE DESCRIPTION --}}
        {{-- SIDEBAR AND CATALOGUE LAYOUT --}}
        <div class="grid grid-cols-1 lg:grid-cols-[220px_minmax(0,1fr)] gap-10">

            {{-- LEFT SIDEBAR --}}
            <aside class="space-y-10">

                {{-- PRODUCT FILTER --}}
                <div>
                    <h2 class="font-['Kalam'] text-2xl font-bold mb-4">
                        Products
                    </h2>

                    <div class="flex flex-col gap-3">

                        {{-- ALL PRODUCTS --}}
                        <a href="{{ route(
                            'products.index',
                            array_filter([
                                'colour' => request('colour'),
                            ]),
                        ) }}"
                            class="{{ !request()->filled('product') ? 'text-pink-600 font-bold' : 'text-gray-700' }}
                            hover:text-pink-600 transition-colors">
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
                                class="{{ request()->integer('type') === $productType->id ? 'text-pink-600 font-bold' : 'text-gray-700' }}
            hover:text-pink-600 transition-colors">
                                {{ $productType->type_name }}
                            </a>
                        @endforeach


                    </div>
                </div>

                {{-- COLOUR FILTER --}}
                <div>
                    <h2 class="font-['Kalam'] text-2xl font-bold mb-4">
                        Colours
                    </h2>

                    {{-- TWO ROWS OF FOUR --}}
                    <div class="grid grid-cols-4 gap-3 w-fit">

                        @foreach ($colours as $colour)
                            <a href="{{ route(
                                'products.index',
                                array_filter([
                                    'product' => request('product'),
                                    'colour' => $colour->id,
                                ]),
                            ) }}"
                                title="{{ $colour->colour_name }}" aria-label="Filter by {{ $colour->colour_name }}"
                                @if (request()->integer('colour') === $colour->id) aria-current="true" @endif
                                class="w-9 h-9 rounded-full
                                border-[3px] border-white
                                outline outline-1 outline-gray-200
                                transition-all duration-200
                                {{ request()->integer('colour') === $colour->id
                                    ? 'ring-2 ring-pink-500 ring-offset-2'
                                    : 'hover:ring-2 hover:ring-pink-200' }}"
                                style="background-color: {{ $colour->colour }}"></a>
                        @endforeach

                    </div>

                    {{-- CLEAR COLOUR FILTER --}}
                    @if (request()->filled('colour'))
                        <a href="{{ route(
                            'products.index',
                            array_filter([
                                'product' => request('product'),
                            ]),
                        ) }}"
                            class="inline-block mt-5 text-sm text-gray-500 hover:text-pink-600 transition-colors">
                            Clear colour
                        </a>
                    @endif

                </div>

                {{-- CLEAR ALL FILTERS --}}
                @if (request()->filled('product') || request()->filled('colour'))
                    <a href="{{ route('products.index') }}"
                        class="inline-block text-sm font-semibold text-pink-600 hover:underline">
                        Clear all filters
                    </a>
                @endif

            </aside>

            {{-- RIGHT PRODUCT CATALOGUE --}}
            <div class="min-w-0">

                @if ($variants->isEmpty())

                    {{-- EMPTY FILTER RESULTS --}}
                    <div class="py-16 text-center">

                        <p class="font-['Kalam'] text-2xl font-bold mb-3">
                            No matching products! 🐾
                        </p>

                        <p class="text-gray-600 mb-6">
                            Try choosing another product or colour.
                        </p>

                        <a href="{{ route('products.index') }}"
                            class="inline-block bg-pink-600 text-white font-semibold
                               px-6 py-3 rounded-lg hover:bg-pink-700 transition-colors">
                            View All Products
                        </a>

                    </div>
                @else
                    {{-- PRODUCT GRID --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                        @foreach ($variants as $variant)
                            <a href="{{ route('products.show', [
                                'product' => $variant->product->slug,
                                'variant' => $variant->id,
                            ]) }}"
                                class="group block">

                                {{-- PRODUCT IMAGE --}}
                                <div class="h-72 flex items-center justify-center p-4">

                                    <img src="{{ $variant->variant_image
                                        ? (str_starts_with($variant->variant_image, 'variants/')
                                            ? Storage::url($variant->variant_image)
                                            : asset($variant->variant_image))
                                        : '' }}"
                                        alt="{{ $variant->product->product_name }} - {{ $variant->colour?->colour_name ?? 'Standard' }}"
                                        class="w-full h-64 object-contain group-hover:scale-105 transition-transform duration-300">

                                </div>

                                {{-- PRODUCT DETAILS --}}
                                <div class="p-4">

                                    <h2 class="font-['Kalam'] text-2xl font-bold mb-1">
                                        {{ $variant->product->product_name }}
                                    </h2>

                                    <p class="text-gray-600 mb-2">
                                        {{ $variant->colour?->colour_name ?? 'Standard' }} </p>

                                    <p class="text-pink-600 font-bold text-lg">
                                        £{{ number_format($variant->price, 2) }}
                                    </p>

                                    <span
                                        class="inline-block mt-4 text-sm font-semibold
                                             text-gray-700 group-hover:text-pink-600
                                             transition-colors">
                                        View Product &rarr;
                                    </span>

                                </div>

                            </a>
                        @endforeach

                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-12">
                        {{ $variants->links() }}
                    </div>

                @endif

            </div>

        </div>

    </section>

@endsection
