@extends('layouts.app')

@section('title', 'Checkout | Floofers')

@section('content')
    <main class="max-w-6xl mx-auto px-6" style="padding-top: 112px; padding-bottom: 120px;">

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                <p class="font-semibold mb-2">
                    Please check the following:
                </p>

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-10">
            <h1 class="font-kalam font-bold text-5xl text-floofers-dark">
                Checkout
            </h1>
            <p class="text-gray-500 mt-2">
                Almost there! Let's get your Floofers goodies on their way.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- DELIVERY DETAILS --}}
            <section class="lg:col-span-2">

                <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">

                    <h2 class="font-kalam font-bold text-3xl text-floofers-dark mb-6">
                        Delivery details
                    </h2>

                    <p class="text-sm text-gray-500 mb-6">
                        Ordering as {{ auth()->user()->name }}
                        ({{ auth()->user()->email }})
                    </p>

                    <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div class="md:col-span-2">
                                <label for="address_line_1" class="block font-medium mb-2">
                                    Address line 1 *
                                </label>
                                <input type="text" id="address_line_1" name="address_line_1"
                                    value="{{ old('address_line_1') }}" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                @error('address_line_1')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="address_line_2" class="block font-medium mb-2">
                                    Address line 2 (optional)
                                </label>
                                <input type="text" id="address_line_2" name="address_line_2"
                                    value="{{ old('address_line_2') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3">
                            </div>

                            <div>
                                <label for="town_city" class="block font-medium mb-2">
                                    Town / City *
                                </label>
                                <input type="text" id="town_city" name="town_city" value="{{ old('town_city') }}"
                                    required class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                @error('town_city')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="county" class="block font-medium mb-2">
                                    County (optional)
                                </label>
                                <input type="text" id="county" name="county" value="{{ old('county') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3">
                            </div>

                            <div>
                                <label for="postcode" class="block font-medium mb-2">
                                    Postcode *
                                </label>
                                <input type="text" id="postcode" name="postcode" value="{{ old('postcode') }}" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3">
                                @error('postcode')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block font-medium mb-2">
                                    Phone (optional)
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3">
                            </div>

                        </div>

                        <input type="hidden" name="country" value="United Kingdom">
                    </form>

                </div>
            </section>

            {{-- ORDER SUMMARY --}}
            <aside class="lg:col-span-1">

                <div class="bg-floofers-surface rounded-2xl p-7 border border-gray-200">

                    <h2 class="font-kalam font-bold text-3xl text-floofers-dark mb-6">
                        Your crate
                    </h2>

                    <div class="space-y-5">

                        @foreach ($variants as $variant)
                            @php
                                $quantity = $crate[$variant->id] ?? 0;
                                $lineTotal = $variant->price * $quantity;
                            @endphp

                            <div class="flex justify-between gap-4 text-sm">

                                <div>
                                    <p class="font-semibold text-floofers-dark">
                                        {{ $variant->product->product_name }}
                                    </p>

                                    <p class="text-gray-500">
                                        {{ $variant->colour->colour_name }}
                                        × {{ $quantity }}
                                    </p>
                                </div>


                                <span class="font-semibold whitespace-nowrap">
                                    £{{ number_format($lineTotal, 2) }}
                                </span>
                            </div>
                        @endforeach

                    </div>

                    <div class="border-t border-gray-300 mt-6 pt-5">

                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-floofers-pink">
                                £{{ number_format($subtotal, 2) }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-500 mt-2">
                            Delivery charges are not included.
                        </p>
                    </div>


                    <button type="submit" form="checkout-form"
                        class="w-full mt-7 bg-floofers-pink text-white font-semibold py-4 rounded-xl hover:opacity-90 transition cursor-pointer">
                        Place Test Order
                    </button>


                    <a href="{{ route('crate.index') }}"
                        class="block text-center text-sm text-gray-500 mt-4 hover:text-floofers-pink">
                        ← Return to crate
                    </a>

                </div>

            </aside>

        </div>
    </main>
@endsection
