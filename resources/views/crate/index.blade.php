@extends('layouts.app')

@section('title', 'Your Crate | Floofers')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-40 pb-12">

        <h1 class="font-['Kalam'] text-4xl font-bold mb-8">
            Your Crate
        </h1>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-floofers-pink/30 bg-floofers-pink/10 px-6 py-4 text-floofers-dark">
                {{ session('success') }}
            </div>
        @endif


        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-6 py-4 text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($variants->isEmpty())

            <p>Your crate is looking a little empty!</p>
        @else
            @php
                $crateTotal = 0;
                $crateHasStockIssues = false;
            @endphp


            <div class="space-y-6">

                @foreach ($variants as $variant)
                    @php
                        $quantity = $crate[$variant->id];
                        $lineTotal = $variant->price * $quantity;
                        $crateTotal += $lineTotal;

                        $availableStock = $variant->stock_quantity;
                        $exceedsStock = $quantity > $availableStock;
                        if ($exceedsStock) {
                            $crateHasStockIssues = true;
                        }
                    @endphp

                    <div class="flex flex-col sm:flex-row gap-6 border-b border-gray-200 pb-6">

                        {{-- PRODUCT IMAGE --}}
                        <img src="{{ asset($variant->variant_image) }}"
                            alt="{{ $variant->product->product_name }} in {{ $variant->colour->colour_name }}"
                            class="w-32 h-32 object-contain">

                        {{-- PRODUCT DETAILS --}}
                        <div class="flex-1">

                            <h2 class="font-['Kalam'] text-2xl font-bold">
                                {{ $variant->product->product_name }}
                            </h2>

                            <p class="text-gray-600">
                                Colour: {{ $variant->colour->colour_name }}
                            </p>

                            <p class="mt-2">
                                £{{ number_format($variant->price, 2) }} each
                            </p>

                            @if ($exceedsStock)
                                <p class="text-sm text-red-600 font-semibold mt-2">
                                    Only {{ $availableStock }} available.
                                    Please reduce your quantity.
                                </p>
                            @else
                                <p class="text-sm text-gray-500 mt-2">
                                    {{ $availableStock }} in stock
                                </p>
                            @endif

                            {{-- QUANTITY CONTROLS --}}
                            <form action="{{ route('crate.update', $variant->id) }}" method="POST"
                                class="flex items-center gap-3 mt-4">
                                @csrf
                                @method('PATCH')

                                @if ($quantity > 1)
                                    {{-- DECREASE QUANTITY --}}
                                    <button type="submit" name="quantity" value="{{ $quantity - 1 }}"
                                        class="w-10 h-10 border-2 border-pink-500 rounded-lg text-pink-600 font-bold hover:bg-pink-50 cursor-pointer"
                                        aria-label="Decrease quantity">
                                        −
                                    </button>
                                @else
                                    {{-- REMOVE ITEM AT QUANTITY 1 --}}
                                    <button type="submit" form="remove-{{ $variant->id }}"
                                        class="w-10 h-10 border-2 border-pink-500 rounded-lg text-pink-600 flex items-center justify-center hover:bg-pink-50 cursor-pointer"
                                        aria-label="Remove item from crate" title="Remove from Crate">
                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                    </button>
                                @endif

                                {{-- CURRENT QUANTITY --}}
                                <span class="font-semibold min-w-8 text-center">
                                    {{ $quantity }}
                                </span>

                                {{-- INCREASE QUANTITY --}}
                                <button type="submit" name="quantity" value="{{ $quantity + 1 }}"
                                    @disabled($quantity >= min(99, $availableStock))
                                    class="w-10 h-10 border-2 border-pink-500 rounded-lg text-pink-600 font-bold hover:bg-pink-50 cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed"
                                    aria-label="Increase quantity">
                                    +
                                </button>

                            </form>

                            {{-- HIDDEN REMOVE FORM --}}
                            <form id="remove-{{ $variant->id }}" action="{{ route('crate.destroy', $variant->id) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                            </form>

                        </div>

                        {{-- LINE TOTAL --}}
                        <p class="text-xl font-bold">
                            £{{ number_format($lineTotal, 2) }}
                        </p>

                    </div>
                @endforeach

            </div>

            {{-- CRATE TOTAL --}}
            <div class="flex justify-between items-center mt-8 pt-6 border-t-2 border-pink-500">

                <span class="text-xl font-semibold">
                    Subtotal
                </span>

                <span class="text-2xl font-bold">
                    £{{ number_format($crateTotal, 2) }}
                </span>

            </div>

            <div class="mt-8">

                @if ($crateHasStockIssues)
                    <p class="text-sm text-red-600 font-semibold mb-4">
                        Some items in your crate exceed available stock.
                        Please adjust their quantities before checkout.
                    </p>

                    <button type="button" disabled
                        class="w-full bg-gray-300 text-gray-600 font-bold py-4 px-8 rounded-xl cursor-not-allowed">
                        CHECKOUT UNAVAILABLE
                    </button>
                @else
                    <a href="{{ route('checkout.index') }}"
                        class="block w-full text-center bg-pink-500 hover:bg-pink-600 text-white font-bold py-4 px-8 rounded-xl transition-colors">
                        PROCEED TO CHECKOUT
                    </a>
                @endif

            </div>

        @endif

    </section>

@endsection
