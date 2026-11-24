@extends('layouts.app')

@section('title', 'Your Crate | Floofers')

@section('content')

    @php
        $crateTotal = 0;
        $crateHasStockIssues = false;
        $crateItemCount = 0;
    @endphp

    <section class="relative overflow-clip bg-floofers-surface">

        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl">
        </div>

        <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl">
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 pt-28 pb-10 sm:px-6 lg:pt-36 lg:pb-16">

            {{-- CONTINUE SHOPPING --}}
            <a href="{{ route('products.index') }}"
                class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-floofers-pink transition-colors hover:text-pink-700">

                <i class="fa-solid fa-arrow-left" aria-hidden="true">
                </i>

                Continue Shopping

            </a>

            {{-- PAGE HEADING --}}
            <div class="mb-6 text-center lg:mb-8 lg:text-left">

                <h1 class="font-kalam text-3xl font-bold text-floofers-dark lg:text-4xl">

                    Your <span class="text-floofers-pink">Crate</span>

                </h1>



            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div role="status"
                    class="mb-6 rounded-xl border border-floofers-pink/30 bg-white px-4 py-3 text-sm text-floofers-dark lg:px-6 lg:py-4">

                    {{ session('success') }}

                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div role="alert"
                    class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 lg:px-6 lg:py-4">

                    {{ $errors->first() }}

                </div>
            @endif

            {{-- EMPTY CRATE --}}
            @if ($variants->isEmpty())

                <div
                    class="mx-auto max-w-2xl rounded-3xl border border-floofers-pink/40 bg-white px-6 py-12 text-center shadow-sm lg:py-16">

                    <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-pink-50">

                        <i class="fa-solid fa-basket-shopping text-4xl text-floofers-pink" aria-hidden="true">
                        </i>

                    </div>

                    <h2 class="font-kalam text-3xl font-bold text-floofers-dark">

                        Where's the colour?

                    </h2>

                    <p class="mx-auto mt-3 max-w-sm text-gray-600">

                        Your crate is looking a little empty!
                        Let's find something fabulous for your pup.

                    </p>

                    <div class="mt-8">

                        <x-floofers-button :href="route('products.index')">

                            EXPLORE PRODUCTS

                        </x-floofers-button>

                    </div>

                </div>
            @else
                {{-- CRATE LAYOUT --}}
                <div
                    class="grid grid-cols-1 items-start gap-6
                        lg:grid-cols-[minmax(0,1fr)_340px]
                        lg:gap-8">

                    {{-- PRODUCT CONTAINER --}}
                    <div class="min-w-0 rounded-3xl border border-floofers-pink/40 bg-white p-4 shadow-sm sm:p-6">

                        {{-- CONTAINER HEADING --}}
                        <div class="mb-2 flex items-center justify-between border-b border-pink-100 pb-4">

                            <h2 class="font-kalam text-xl font-bold text-floofers-dark lg:text-2xl">

                                Your Fabulous Finds

                            </h2>

                            <span
                                class="shrink-0 rounded-full bg-pink-50 px-3 py-1 text-xs font-semibold text-floofers-pink">

                                {{ $variants->count() }}
                                {{ $variants->count() === 1 ? 'product' : 'products' }}

                            </span>

                        </div>

                        {{-- PRODUCT ROWS --}}
                        <div class="divide-y divide-pink-100">

                            @foreach ($variants as $variant)
                                @php
                                    $quantity = $crate[$variant->id];
                                    $lineTotal = $variant->price * $quantity;

                                    $crateTotal += $lineTotal;
                                    $crateItemCount += $quantity;

                                    $availableStock = $variant->stock_quantity;
                                    $exceedsStock = $quantity > $availableStock;

                                    if ($exceedsStock) {
                                        $crateHasStockIssues = true;
                                    }

                                    $imageUrl = $variant->variant_image
                                        ? (str_starts_with($variant->variant_image, 'variants/')
                                            ? Storage::url($variant->variant_image)
                                            : asset($variant->variant_image))
                                        : null;
                                @endphp

                                {{-- INDIVIDUAL PRODUCT --}}
                                <div
                                    class="grid grid-cols-[80px_minmax(0,1fr)]
                                        items-start gap-3 py-5
                                        sm:grid-cols-[110px_minmax(0,1fr)]
                                        sm:gap-5 lg:py-6">

                                    {{-- PRODUCT IMAGE --}}
                                    <a href="{{ route('products.show', [
                                        'product' => $variant->product->slug,
                                        'variant' => $variant->id,
                                    ]) }}"
                                        class="flex aspect-square items-center justify-center self-center">

                                        @if ($imageUrl)
                                            <img src="{{ $imageUrl }}"
                                                alt="{{ $variant->product->product_name }} in {{ $variant->colour?->colour_name ?? 'Standard' }}"
                                                class="h-full w-full object-contain" loading="lazy">
                                        @else
                                            <i class="fa-solid fa-image text-3xl text-gray-300" aria-hidden="true">
                                            </i>
                                        @endif

                                    </a>

                                    {{-- PRODUCT INFORMATION --}}
                                    <div class="min-w-0">

                                        {{-- PRODUCT NAME --}}
                                        <a href="{{ route('products.show', [
                                            'product' => $variant->product->slug,
                                            'variant' => $variant->id,
                                        ]) }}"
                                            class="transition-colors hover:text-floofers-pink">

                                            <h3 class="font-kalam text-lg font-bold leading-tight sm:text-xl lg:text-2xl">

                                                {{ $variant->product->product_name }}

                                            </h3>

                                        </a>

                                        {{-- COLOUR --}}
                                        <div class="mt-2 flex items-center gap-2 text-xs text-gray-600 sm:text-sm">

                                            @if ($variant->colour?->colour)
                                                <span class="h-3 w-3 shrink-0 rounded-full border border-gray-200"
                                                    style="background-color: {{ $variant->colour->colour }}">
                                                </span>
                                            @endif

                                            <span>

                                                {{ $variant->colour?->colour_name ?? 'Standard' }}

                                            </span>

                                        </div>

                                        {{-- UNIT PRICE --}}
                                        <p class="mt-2 text-xs text-gray-600 sm:text-sm">

                                            £{{ number_format($variant->price, 2) }} each

                                        </p>

                                        {{-- STOCK AVAILABILITY --}}
                                        @if ($exceedsStock)
                                            <p class="mt-2 text-xs font-semibold text-red-600 sm:text-sm">

                                                Only {{ $availableStock }} available.
                                                Please reduce your quantity.

                                            </p>
                                        @else
                                            <div class="mt-2 flex items-center gap-2">

                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-green-500">
                                                </span>

                                                <p class="text-xs text-gray-500">

                                                    {{ $availableStock }} in stock

                                                </p>

                                            </div>
                                        @endif

                                        {{-- QUANTITY AND LINE TOTAL --}}
                                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                                            {{-- QUANTITY CONTROLS --}}
                                            <form action="{{ route('crate.update', $variant->id) }}" method="POST"
                                                class="inline-flex shrink-0 items-center overflow-hidden rounded-lg border-2 border-floofers-pink">

                                                @csrf
                                                @method('PATCH')

                                                @if ($quantity > 1)
                                                    {{-- DECREASE QUANTITY --}}
                                                    <button type="submit" name="quantity" value="{{ $quantity - 1 }}"
                                                        class="h-9 w-9 cursor-pointer text-lg font-bold text-floofers-pink transition-colors hover:bg-pink-50 sm:h-10 sm:w-10"
                                                        aria-label="Decrease quantity">

                                                        −

                                                    </button>
                                                @else
                                                    {{-- REMOVE ITEM --}}
                                                    <button type="submit" form="remove-{{ $variant->id }}"
                                                        class="flex h-9 w-9 cursor-pointer items-center justify-center text-sm text-floofers-pink transition-colors hover:bg-pink-50 sm:h-10 sm:w-10"
                                                        aria-label="Remove item from crate" title="Remove from Crate">

                                                        <i class="fa-solid fa-trash-can" aria-hidden="true">
                                                        </i>

                                                    </button>
                                                @endif

                                                {{-- CURRENT QUANTITY --}}
                                                <span class="min-w-8 text-center text-sm font-semibold sm:min-w-10">

                                                    {{ $quantity }}

                                                </span>

                                                {{-- INCREASE QUANTITY --}}
                                                <button type="submit" name="quantity" value="{{ $quantity + 1 }}"
                                                    @disabled($quantity >= min(99, $availableStock))
                                                    class="h-9 w-9 cursor-pointer text-lg font-bold text-floofers-pink transition-colors hover:bg-pink-50 disabled:cursor-not-allowed disabled:opacity-30 sm:h-10 sm:w-10"
                                                    aria-label="Increase quantity">

                                                    +

                                                </button>

                                            </form>

                                            {{-- LINE TOTAL --}}
                                            <p class="shrink-0 text-lg font-bold text-floofers-pink sm:text-xl">

                                                £{{ number_format($lineTotal, 2) }}

                                            </p>

                                        </div>

                                        {{-- HIDDEN REMOVE FORM --}}
                                        <form id="remove-{{ $variant->id }}"
                                            action="{{ route('crate.destroy', $variant->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                        </form>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>

                    {{-- ORDER SUMMARY --}}
                    <aside class="min-w-0 lg:sticky lg:top-28">

                        <div class="rounded-3xl border border-floofers-pink/40 bg-white p-5 shadow-sm sm:p-6">

                            {{-- SUMMARY HEADING --}}
                            <h2 class="font-kalam text-2xl font-bold text-floofers-dark">

                                Order Summary

                            </h2>

                            {{-- SUMMARY DETAILS --}}
                            <div class="mt-5 space-y-4">

                                <div class="flex items-center justify-between gap-3 text-sm text-gray-600">

                                    <span>

                                        Items in your crate

                                    </span>

                                    <span class="font-semibold text-floofers-dark">

                                        {{ $crateItemCount }}

                                    </span>

                                </div>

                                <div class="flex items-center justify-between gap-3 text-sm text-gray-600">

                                    <span>

                                        Subtotal

                                    </span>

                                    <span class="font-semibold text-floofers-dark">

                                        £{{ number_format($crateTotal, 2) }}

                                    </span>

                                </div>

                            </div>

                            {{-- TOTAL --}}
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-pink-100 pt-5">

                                <span class="font-kalam text-xl font-bold text-floofers-dark">

                                    Crate Total

                                </span>

                                <span class="text-2xl font-bold text-floofers-pink">

                                    £{{ number_format($crateTotal, 2) }}

                                </span>

                            </div>

                            {{-- CHECKOUT --}}
                            <div class="mt-6">

                                @if ($crateHasStockIssues)
                                    <div role="alert"
                                        class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs font-medium leading-relaxed text-red-600">

                                        <i class="fa-solid fa-circle-exclamation mr-1" aria-hidden="true">
                                        </i>

                                        Some items in your crate exceed available
                                        stock. Please adjust their quantities
                                        before checkout.

                                    </div>

                                    <x-floofers-button type="button" disabled class="w-full">

                                        CHECKOUT UNAVAILABLE

                                    </x-floofers-button>
                                @else
                                    <x-floofers-button :href="route('checkout.index')" class="w-full">

                                        <span class="inline-flex items-center justify-center gap-2">

                                            CHECKOUT

                                            <i class="fa-solid fa-arrow-right" aria-hidden="true">
                                            </i>

                                        </span>

                                    </x-floofers-button>
                                @endif

                            </div>

                            {{-- CONTINUE SHOPPING --}}
                            <div class="mt-4">

                                <x-floofers-button :href="route('products.index')" variant="secondary" class="w-full">

                                    KEEP SHOPPING

                                </x-floofers-button>

                            </div>

                        </div>

                        {{-- BRAND MESSAGE --}}
                        <div class="px-4 pt-5 text-center">

                            <p class="font-kalam text-lg font-bold text-floofers-pink">

                                Life's too short for boring fur!

                            </p>

                        </div>

                    </aside>

                </div>

            @endif

        </div>

    </section>

@endsection
