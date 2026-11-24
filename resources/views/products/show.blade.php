@extends('layouts.app')

@section('title', $product->product_name . ' | Floofers')

@section('description', $product->product_description)

@section('content')

    @php
        $variantOptions = $product->variants
            ->map(function ($variant) {
                return [
                    'id' => $variant->id,
                    'colour_id' => $variant->colour_id,
                    'name' => $variant->colour?->colour_name ?? 'Standard',
                    'hex' => $variant->colour?->colour,

                    'image' => $variant->variant_image
                        ? (str_starts_with($variant->variant_image, 'variants/')
                            ? Storage::url($variant->variant_image)
                            : asset($variant->variant_image))
                        : null,

                    'price' => number_format($variant->price, 2),
                    'stock_quantity' => $variant->stock_quantity,
                ];
            })
            ->values();

        // Retrieve quantities already in the customer's crate
        $crate = session('crate', []);

        $crateQuantities = collect($crate)->mapWithKeys(
            fn($quantity, $variantId) => [
                $variantId => (int) $quantity,
            ],
        );

        // Colours with eligible related products
        $relatedColourIds = $relatedVariants->pluck('colour_id')->unique()->values();
    @endphp

    <div x-data="{
        variants: @js($variantOptions),
        crateQuantities: @js($crateQuantities),
        relatedColourIds: @js($relatedColourIds),
    
        selectedIndex: 0,
        quantity: 1,
    
        init() {
            const requestedVariant = @js(request()->integer('variant'));
    
            const index = this.variants.findIndex(
                variant => variant.id === requestedVariant
            );
    
            if (index !== -1) {
                this.selectedIndex = index;
            }
    
            this.$watch('selectedIndex', () => {
                this.quantity = this.availableStock > 0 ? 1 : 0;
            });
    
            this.quantity = this.availableStock > 0 ? 1 : 0;
        },
    
        get selected() {
            return this.variants[this.selectedIndex] ?? null;
        },
    
        get quantityInCrate() {
            return Number(
                this.crateQuantities[this.selected?.id] ?? 0
            );
        },
    
        get availableStock() {
            return Math.max(
                0,
                Number(this.selected?.stock_quantity ?? 0) -
                this.quantityInCrate
            );
        },
    
        get hasRelatedProducts() {
            return this.selected !== null &&
                this.relatedColourIds.includes(
                    this.selected.colour_id
                );
        }
    }">

        {{-- MAIN PRODUCT SECTION --}}
        <section class="relative overflow-clip bg-floofers-surface">

            {{-- BACKGROUND EFFECTS --}}
            <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl">
            </div>

            <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl">
            </div>

            <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl">
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 pt-28 pb-8 sm:px-6 lg:pt-36 lg:pb-16">

                {{-- BACK TO SHOP --}}
                <a href="{{ route('products.index') }}"
                    class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-floofers-pink transition-colors hover:text-pink-700 lg:mb-6">

                    <i class="fa-solid fa-arrow-left" aria-hidden="true">
                    </i>

                    Back to Shop

                </a>

                {{-- CRATE FEEDBACK --}}
                @if (session('success'))
                    <div role="status"
                        class="mb-6 rounded-xl border border-floofers-pink/30 bg-white px-4 py-3 text-sm text-floofers-dark lg:px-6 lg:py-4 lg:text-base">

                        {{ session('success') }}

                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert"
                        class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 lg:px-6 lg:py-4 lg:text-base">

                        {{ $errors->first() }}

                    </div>
                @endif

                {{-- MAIN PRODUCT CONTAINER --}}
                <div
                    class="grid grid-cols-1 items-start gap-4
                        rounded-3xl border border-floofers-pink/40
                        bg-white p-4 shadow-sm
                        sm:p-8 lg:grid-cols-2 lg:gap-12 lg:p-10">

                    {{-- PRODUCT IMAGE --}}
                    <div
                        class="mx-auto flex aspect-square w-full max-w-[280px]
                            min-w-0 items-center justify-center
                            sm:max-w-sm lg:max-w-none lg:self-center">

                        <img x-show="selected && selected.image" :src="selected?.image"
                            :alt="@js($product->product_name) + ' - ' + selected?.name"
                            class="h-full w-full max-w-lg object-contain transition-opacity duration-200">

                        {{-- MISSING IMAGE --}}
                        <div x-show="!selected?.image" x-cloak class="text-center text-gray-400">

                            <i class="fa-solid fa-image mb-3 text-4xl" aria-hidden="true">
                            </i>

                            <p class="text-sm">
                                Image unavailable
                            </p>

                        </div>

                    </div>

                    {{-- PRODUCT INFORMATION --}}
                    <div class="min-w-0 space-y-4 lg:space-y-6">

                        {{-- CATEGORY --}}
                        <p
                            class="text-center text-xs font-semibold uppercase tracking-widest text-floofers-pink lg:text-left">

                            {{ $product->productType?->type_name ?? 'Floofers' }}

                        </p>

                        {{-- PRODUCT NAME AND PRICE --}}
                        <div class="text-center lg:text-left">

                            <h1
                                class="font-kalam text-2xl font-bold leading-tight text-floofers-dark sm:text-3xl lg:text-4xl">

                                {{ $product->product_name }}

                            </h1>

                            <div class="mt-3 flex flex-wrap items-center justify-center gap-3 lg:justify-start">

                                {{-- PRICE --}}
                                <p class="text-2xl font-bold text-floofers-pink lg:text-3xl">

                                    <span x-text="selected ? '£' + selected.price : 'Unavailable'">
                                    </span>

                                </p>

                                {{-- MOBILE PRODUCT SIZE --}}
                                @if ($product->productType)
                                    <div
                                        class="inline-flex items-center gap-1 rounded-lg bg-pink-50 px-3 py-2 text-xs text-gray-600 lg:hidden">

                                        <span class="font-semibold">
                                            Size:
                                        </span>

                                        {{ $product->productType->amount }}
                                        {{ $product->productType->unit }}

                                    </div>
                                @endif

                            </div>

                        </div>

                        {{-- PRODUCT DESCRIPTION --}}
                        <p class="text-sm leading-relaxed text-gray-600 sm:text-base">

                            {{ $product->product_description }}

                        </p>

                        {{-- DESKTOP PRODUCT SIZE --}}
                        @if ($product->productType)
                            <div
                                class="hidden items-center gap-2 rounded-lg bg-pink-50 px-4 py-2 text-sm text-gray-600 lg:inline-flex">

                                <span class="font-semibold">
                                    Size:
                                </span>

                                {{ $product->productType->amount }}
                                {{ $product->productType->unit }}

                            </div>
                        @endif

                        {{-- COLOUR OPTIONS --}}
                        <div class="border-t border-pink-100 pt-4 text-center lg:pt-6 lg:text-left">

                            <h2 class="mb-2 font-kalam text-xl font-bold text-floofers-dark lg:text-2xl">

                                Pick Your Colour

                            </h2>

                            <p class="mb-4 text-sm text-gray-600 lg:mb-5">

                                Selected:

                                <span x-text="selected?.name" class="font-semibold text-floofers-pink">
                                </span>

                            </p>

                            {{-- COLOUR SWATCHES --}}
                            <div
                                class="mx-auto grid w-full max-w-[280px]
                                    grid-cols-4 justify-items-center gap-x-3 gap-y-4
                                    lg:mx-0 lg:flex lg:max-w-none
                                    lg:flex-wrap lg:justify-start lg:gap-3">

                                <template x-for="(variant, index) in variants" :key="variant.id">

                                    <button type="button" @click="selectedIndex = index"
                                        :style="variant.hex ? { backgroundColor: variant.hex } : {}" :title="variant.name"
                                        :aria-label="'Select ' + variant.name" :aria-pressed="selectedIndex === index"
                                        :class="[
                                            selectedIndex === index ?
                                            'ring-2 ring-pink-500 ring-offset-2' :
                                            'hover:scale-105',
                                        
                                            variant.hex ?
                                            'h-10 w-10 rounded-full' :
                                            'col-span-4 rounded-xl bg-gray-100 px-5 py-3'
                                        ]"
                                        class="cursor-pointer border border-gray-200 transition-all duration-200">

                                        <span x-show="!variant.hex" x-text="variant.name" class="text-sm font-semibold">
                                        </span>

                                    </button>

                                </template>

                            </div>

                        </div>

                        {{-- QUANTITY SELECTOR --}}
                        <div class="border-t border-pink-100 pt-4 lg:pt-6">

                            <h2 class="mb-3 font-kalam text-xl font-bold text-floofers-dark">

                                Quantity

                            </h2>

                            {{-- QUANTITY AND STOCK --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 lg:flex-col lg:items-start">

                                <div role="group" aria-label="Product quantity"
                                    class="inline-flex shrink-0 items-center overflow-hidden rounded-xl border-2 border-floofers-pink">

                                    {{-- DECREASE QUANTITY --}}
                                    <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                                        :disabled="quantity <= 1"
                                        class="h-11 w-10 text-xl font-semibold text-floofers-pink transition-colors hover:bg-pink-50 disabled:cursor-not-allowed disabled:text-gray-300 lg:w-11"
                                        aria-label="Decrease quantity">

                                        −

                                    </button>

                                    {{-- CURRENT QUANTITY --}}
                                    <span x-text="quantity" class="w-10 text-center font-semibold lg:w-12"
                                        aria-live="polite">
                                    </span>

                                    {{-- INCREASE QUANTITY --}}
                                    <button type="button" @click="quantity = Math.min(availableStock, quantity + 1)"
                                        :disabled="quantity >= availableStock"
                                        class="h-11 w-10 text-xl font-semibold text-floofers-pink transition-colors hover:bg-pink-50 disabled:cursor-not-allowed disabled:text-gray-300 lg:w-11"
                                        aria-label="Increase quantity">

                                        +

                                    </button>

                                </div>

                                {{-- STOCK AVAILABILITY --}}
                                <div class="flex items-center gap-2">

                                    <span class="h-2 w-2 shrink-0 rounded-full"
                                        :class="availableStock > 0 ?
                                            'bg-green-500' :
                                            'bg-red-500'">
                                    </span>

                                    <p class="text-xs text-gray-500 lg:text-sm"
                                        x-text="availableStock > 0
                                            ? `${availableStock} available`
                                            : 'No additional stock available'">
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- ADD TO CRATE --}}
                        <form action="{{ route('crate.store') }}" method="POST">

                            @csrf

                            {{-- SELECTED VARIANT --}}
                            <input type="hidden" name="variant_id" :value="selected?.id">

                            {{-- SELECTED QUANTITY --}}
                            <input type="hidden" name="quantity" :value="quantity">

                            {{-- REUSABLE BUTTON --}}
                            <x-floofers-button type="submit" size="lg" class="w-full"
                                x-bind:disabled="!selected || availableStock <= 0 || quantity < 1 || quantity > availableStock">

                                <span class="inline-flex items-center justify-center gap-3">

                                    <i class="fa-solid fa-basket-shopping" aria-hidden="true">
                                    </i>

                                    <span
                                        x-text="availableStock <= 0
                                            ? 'UNAVAILABLE'
                                            : 'ADD TO CRATE'">
                                    </span>

                                </span>

                            </x-floofers-button>

                        </form>

                    </div>

                </div>

            </div>

        </section>

        {{-- RELATED PRODUCTS --}}
        @if ($relatedVariants->isNotEmpty())

            <section x-show="hasRelatedProducts" x-cloak
                class="border-t border-floofers-pink/30 bg-pink-50 py-8 sm:py-12 lg:py-16">

                <div class="mx-auto max-w-7xl px-4 sm:px-6">

                    {{-- SECTION HEADING --}}
                    <div class="mb-6 text-center lg:mb-8">

                        <h2 class="font-kalam text-3xl font-bold text-floofers-dark lg:text-4xl">

                            Complete the

                            <span class="text-floofers-pink">
                                Look!
                            </span>

                        </h2>

                        <p class="mt-2 text-sm text-gray-600 sm:text-base lg:mt-3">

                            More fabulous finds in

                            <span x-text="selected?.name" class="font-semibold text-floofers-pink">
                            </span>.

                        </p>

                    </div>

                    {{-- RELATED PRODUCT CARDS --}}
                    <div class="mx-auto flex max-w-5xl flex-wrap justify-center gap-3 sm:gap-6">

                        @foreach ($relatedVariants as $relatedVariant)
                            <div x-show="selected && selected.colour_id === @js($relatedVariant->colour_id)" x-cloak
                                class="w-[calc(50%_-_6px)] min-w-0 max-w-[280px] sm:w-[calc(50%_-_12px)] lg:w-[280px]">

                                <x-product-card :variant="$relatedVariant" />

                            </div>
                        @endforeach

                    </div>

                    {{-- CONTINUE SHOPPING --}}
                    <div class="mt-6 text-center lg:mt-8">

                        <x-floofers-button :href="route('products.index')" variant="secondary" size="md">

                            EXPLORE ALL PRODUCTS

                        </x-floofers-button>

                    </div>

                </div>

            </section>

        @endif

    </div>

@endsection
