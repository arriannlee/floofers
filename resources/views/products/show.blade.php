@extends('layouts.app')

@section('title', $product->product_name . ' | Floofers')

@section('description', $product->product_description)

@section('content')



    @php
        $selectedVariant = $product->variants->first();

        $variantOptions = $product->variants
            ->map(function ($variant) {
                return [
                    'id' => $variant->id,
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
    @endphp


    <section class="max-w-7xl mx-auto px-6 pt-40 pb-12" x-data="{
        variants: @js($variantOptions),
        crateQuantities: @js($crateQuantities),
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
            return Number(this.crateQuantities[this.selected?.id] ?? 0);
        },
    
        get availableStock() {
            return Math.max(
                0,
                Number(this.selected?.stock_quantity ?? 0) - this.quantityInCrate
            );
        }
    
    }">



        {{-- CRATE FEEDBACK --}}

        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-6 py-4 text-green-800">

                {{ session('success') }}

            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-6 py-4 text-red-800">

                {{ $errors->first() }}

            </div>
        @endif
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

            {{-- PRODUCT IMAGE --}}
            <div class="flex items-center justify-center">

                <img x-show="selected && selected.image" :src="selected?.image" :alt="selected?.name"
                    class="w-full max-w-md object-contain transition-opacity duration-200">

            </div>

            {{-- PRODUCT INFORMATION --}}
            <div class="space-y-6">

                <div>
                    <h1 class="font-['Kalam'] text-4xl font-bold">
                        {{ $product->product_name }}
                    </h1>

                    <p class="text-2xl font-semibold mt-4">
                        <span x-text="selected ? '£' + selected.price : 'Unavailable'"></span>
                    </p>
                </div>

                <p class="text-gray-600 leading-relaxed">
                    {{ $product->product_description }}
                </p>

                <p class="text-sm text-gray-500">
                    Size:
                    {{ $product->productType->amount }}
                    {{ $product->productType->unit }}
                </p>


                {{-- VARIANT OPTIONS --}}
                <div>
                    <h2 class="font-semibold mb-4">
                        Choose your option
                    </h2>

                    <div class="flex flex-wrap gap-4">

                        <template x-for="(variant, index) in variants" :key="variant.id">

                            <button type="button" @click="selectedIndex = index"
                                :style="variant.hex ? { backgroundColor: variant.hex } : {}"
                                :title="variant.name" :aria-label="'Select ' + variant.name"
                                :aria-pressed="selectedIndex === index"
                                :class="[
                                    selectedIndex === index ?
                                    'ring-2 ring-pink-500 ring-offset-4' :
                                    'hover:scale-105',
                                    variant.hex ?
                                    'w-11 h-11 rounded-full' :
                                    'px-5 py-3 rounded-xl bg-gray-100'
                                ]"
                                class="border border-gray-200 transition-all duration-200 cursor-pointer">
                                <span x-show="!variant.hex" x-text="variant.name" class="font-semibold text-sm"></span>
                            </button>

                        </template>

                    </div>
                </div>



                {{-- QUANTITY SELECTOR --}}
                <div>
                    <label class="block font-semibold mb-3">
                        Quantity
                    </label>

                    <div class="inline-flex items-center border-2 border-pink-500 rounded-xl overflow-hidden">

                        {{-- DECREASE --}}
                        <button type="button" @click="quantity = Math.max(1, quantity - 1)" :disabled="quantity <= 1"
                            :class="quantity <= 1 ?
                                'text-gray-300 cursor-not-allowed' :
                                'text-pink-600 hover:bg-pink-50'"
                            class="w-12 h-12 text-xl font-semibold transition" aria-label="Decrease quantity">
                            −
                        </button>

                        {{-- CURRENT QUANTITY --}}
                        <span x-text="quantity" class="w-12 text-center font-semibold" aria-live="polite">
                        </span>

                        {{-- INCREASE --}}
                        <button type="button" @click="quantity = Math.min(availableStock, quantity + 1)"
                            :disabled="quantity >= availableStock"
                            :class="quantity >= availableStock ?
                                'text-gray-300 bg-gray-50 cursor-not-allowed' :
                                'text-pink-600 hover:bg-pink-50'"
                            class="w-12 h-12 text-xl font-semibold transition" aria-label="Increase quantity">
                            +
                        </button>

                    </div>

                    <p class="text-sm text-gray-500 mt-2" x-text="`${availableStock} available`">
                    </p>
                </div>

                {{-- ADD TO CRATE --}}
                <form action="{{ route('crate.store') }}" method="POST">

                    @csrf

                    {{-- Selected product variant --}}
                    <input type="hidden" name="variant_id" :value="selected?.id">

                    {{-- Selected quantity --}}
                    <input type="hidden" name="quantity" :value="quantity">

                    <button type="submit" :disabled="!selected || availableStock <= 0"
                        class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-4 px-8 rounded-xl transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">

                        <span x-text="availableStock <= 0 ? 'UNAVAILABLE' : 'ADD TO CRATE'"></span>

                    </button>


                </form>

            </div>

        </div>

    </section>

@endsection
