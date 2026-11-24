@extends('layouts.app')

@section('title', 'Checkout | Floofers')

@section('content')

    <section class="relative bg-floofers-surface">

        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">

            <div class="absolute -left-20 top-16 h-72 w-72
                rounded-full bg-floofers-pink/20 blur-3xl">
            </div>

            <div class="absolute -right-20 bottom-0 h-80 w-80
                rounded-full bg-cyan-400/25 blur-3xl">
            </div>

            <div class="absolute right-1/4 top-16 h-32 w-32
                rounded-full bg-fuchsia-300/30 blur-2xl">
            </div>

        </div>

        <div
            class="relative z-10 mx-auto max-w-7xl
            px-4 pt-28 pb-12
            sm:px-6 sm:pt-32
            lg:pt-40 lg:pb-16">

            {{-- BACK TO CRATE --}}
            <a href="{{ route('crate.index') }}"
                class="mb-6 inline-flex items-center gap-2
                    text-sm font-semibold text-floofers-pink
                    transition-colors hover:text-pink-700">

                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>

                Back to Crate

            </a>

            {{-- PAGE HEADING --}}
            <div class="mb-8 text-center lg:mb-10 lg:text-left">

                <h1 class="font-kalam text-4xl font-bold
                    text-floofers-dark lg:text-5xl">

                    Checkout

                </h1>

                <p class="mt-2 text-sm leading-relaxed
                    text-gray-600 sm:text-base">

                    Almost there! Let's get your Floofers goodies
                    on their way.

                </p>

            </div>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())

                <div role="alert"
                    class="mb-6 rounded-xl border border-red-200
                        bg-red-50 p-4 text-red-700">

                    <p class="mb-2 font-semibold">
                        Please check the following:
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            {{-- CHECKOUT LAYOUT --}}
            <div class="grid grid-cols-1 items-start gap-6
                lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-8">

                {{-- DELIVERY DETAILS --}}
                <div
                    class="min-w-0 rounded-3xl border
                    border-floofers-pink/40 bg-white
                    p-5 shadow-sm sm:p-7 lg:p-8">

                    <div class="mb-6 flex items-center gap-3">

                        <div
                            class="flex h-11 w-11 shrink-0
                            items-center justify-center rounded-full
                            bg-pink-50 text-floofers-pink">

                            <i class="fa-solid fa-truck" aria-hidden="true"></i>

                        </div>

                        <h2
                            class="font-kalam text-2xl font-bold
                            text-floofers-dark sm:text-3xl">

                            Delivery Details

                        </h2>

                    </div>

                    {{-- CUSTOMER DETAILS --}}
                    <div class="mb-6 rounded-xl bg-floofers-surface p-4">

                        <p
                            class="mb-1 text-xs font-semibold
                            uppercase tracking-wider text-floofers-pink">

                            Ordering as

                        </p>

                        <p class="font-semibold text-floofers-dark">

                            {{ auth()->user()->name }}

                        </p>

                        <p class="break-all text-sm text-gray-500">

                            {{ auth()->user()->email }}

                        </p>

                    </div>

                    {{-- CHECKOUT FORM --}}
                    <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}">

                        @csrf

                        @php
                            $inputClasses = 'w-full rounded-xl border
                                border-gray-300 bg-white px-4 py-3
                                text-base text-floofers-dark
                                outline-none transition-colors
                                focus:border-floofers-pink
                                focus:ring-2 focus:ring-floofers-pink/20';

                            $labelClasses = 'mb-2 block text-sm
                                font-semibold text-floofers-dark';
                        @endphp

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            {{-- ADDRESS LINE 1 --}}
                            <div class="md:col-span-2">

                                <label for="address_line_1" class="{{ $labelClasses }}">

                                    Address line 1
                                    <span class="text-floofers-pink">*</span>

                                </label>

                                <input type="text" id="address_line_1" name="address_line_1"
                                    value="{{ old('address_line_1') }}" autocomplete="address-line1" required
                                    class="{{ $inputClasses }}">

                                @error('address_line_1')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- ADDRESS LINE 2 --}}
                            <div class="md:col-span-2">

                                <label for="address_line_2" class="{{ $labelClasses }}">

                                    Address line 2
                                    <span class="font-normal text-gray-500">
                                        (optional)
                                    </span>

                                </label>

                                <input type="text" id="address_line_2" name="address_line_2"
                                    value="{{ old('address_line_2') }}" autocomplete="address-line2"
                                    class="{{ $inputClasses }}">

                                @error('address_line_2')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- TOWN / CITY --}}
                            <div>

                                <label for="town_city" class="{{ $labelClasses }}">

                                    Town / City
                                    <span class="text-floofers-pink">*</span>

                                </label>

                                <input type="text" id="town_city" name="town_city" value="{{ old('town_city') }}"
                                    autocomplete="address-level2" required class="{{ $inputClasses }}">

                                @error('town_city')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- COUNTY --}}
                            <div>

                                <label for="county" class="{{ $labelClasses }}">

                                    County
                                    <span class="font-normal text-gray-500">
                                        (optional)
                                    </span>

                                </label>

                                <input type="text" id="county" name="county" value="{{ old('county') }}"
                                    autocomplete="address-level1" class="{{ $inputClasses }}">

                                @error('county')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- POSTCODE --}}
                            <div>

                                <label for="postcode" class="{{ $labelClasses }}">

                                    Postcode
                                    <span class="text-floofers-pink">*</span>

                                </label>

                                <input type="text" id="postcode" name="postcode" value="{{ old('postcode') }}"
                                    autocomplete="postal-code" autocapitalize="characters" required
                                    class="{{ $inputClasses }}">

                                @error('postcode')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- PHONE --}}
                            <div>

                                <label for="phone" class="{{ $labelClasses }}">

                                    Phone
                                    <span class="font-normal text-gray-500">
                                        (optional)
                                    </span>

                                </label>

                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                    autocomplete="tel" class="{{ $inputClasses }}">

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- COUNTRY --}}
                            <div class="md:col-span-2">

                                <p class="{{ $labelClasses }}">
                                    Country
                                </p>

                                <div
                                    class="flex items-center gap-3
                                    rounded-xl border border-gray-200
                                    bg-gray-50 px-4 py-3 text-sm
                                    text-gray-600">

                                    <i class="fa-solid fa-earth-europe
                                        text-floofers-pink"
                                        aria-hidden="true"></i>

                                    United Kingdom

                                </div>

                                <input type="hidden" name="country" value="United Kingdom">

                            </div>

                        </div>

                        <p class="mt-5 text-xs text-gray-500">

                            <span class="text-floofers-pink">*</span>
                            Required fields

                        </p>

                    </form>

                </div>

                {{-- ORDER SUMMARY --}}
                <aside class="min-w-0 lg:sticky lg:top-28">

                    <div
                        class="rounded-3xl border
                        border-floofers-pink/40 bg-white
                        p-5 shadow-sm sm:p-6">

                        {{-- SUMMARY HEADING --}}
                        <div class="mb-6 flex items-center gap-3">

                            <div
                                class="flex h-11 w-11 shrink-0
                                items-center justify-center rounded-full
                                bg-pink-50 text-floofers-pink">

                                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>

                            </div>

                            <h2
                                class="font-kalam text-2xl font-bold
                                text-floofers-dark sm:text-3xl">

                                Your Crate

                            </h2>

                        </div>

                        {{-- ORDER ITEMS --}}
                        <div class="divide-y divide-pink-100">

                            @foreach ($variants as $variant)
                                @php
                                    $quantity = $crate[$variant->id] ?? 0;

                                    $lineTotal = $variant->price * $quantity;

                                    $image = $variant->variant_image
                                        ? (str_starts_with($variant->variant_image, 'variants/')
                                            ? Storage::url($variant->variant_image)
                                            : asset($variant->variant_image))
                                        : null;
                                @endphp

                                <div
                                    class="flex items-center gap-3 py-4
                                    first:pt-0 last:pb-0">

                                    {{-- PRODUCT IMAGE --}}
                                    <div
                                        class="flex h-16 w-16 shrink-0
                                        items-center justify-center
                                        overflow-hidden rounded-xl
                                        border border-pink-100 bg-white">

                                        @if ($image)
                                            <img src="{{ $image }}" alt="{{ $variant->product->product_name }}"
                                                class="h-full w-full object-contain" loading="lazy">
                                        @else
                                            <i class="fa-solid fa-paw
                                                text-floofers-pink/40"
                                                aria-hidden="true"></i>
                                        @endif

                                    </div>

                                    {{-- PRODUCT INFORMATION --}}
                                    <div class="min-w-0 flex-1">

                                        <p
                                            class="text-sm font-semibold
                                            leading-snug text-floofers-dark">

                                            {{ $variant->product->product_name }}

                                        </p>

                                        <div
                                            class="mt-1 flex flex-wrap
                                            items-center gap-1.5 text-xs
                                            text-gray-500">

                                            @if ($variant->colour?->colour)
                                                <span
                                                    class="h-3 w-3 shrink-0
                                                    rounded-full border
                                                    border-gray-200"
                                                    style="background-color: {{ $variant->colour->colour }}"
                                                    aria-hidden="true">
                                                </span>
                                            @endif

                                            <span>

                                                {{ $variant->colour?->colour_name ?? 'Standard' }}

                                            </span>

                                            <span>× {{ $quantity }}</span>

                                        </div>

                                    </div>

                                    {{-- LINE TOTAL --}}
                                    <span
                                        class="shrink-0 whitespace-nowrap
                                        text-sm font-bold text-floofers-dark">

                                        £{{ number_format($lineTotal, 2) }}

                                    </span>

                                </div>
                            @endforeach

                        </div>

                        {{-- ORDER TOTALS --}}
                        <div class="mt-6 space-y-3
                            border-t border-pink-100 pt-5">

                            <div
                                class="flex items-center justify-between
                                text-sm text-gray-600">

                                <span>Subtotal</span>

                                <span class="font-semibold">

                                    £{{ number_format($subtotal, 2) }}

                                </span>

                            </div>

                            <div
                                class="flex items-center justify-between
                                text-sm text-gray-600">

                                <span>Delivery</span>

                                <span>Not included</span>

                            </div>

                            <div
                                class="flex items-center justify-between
                                border-t border-pink-100 pt-4">

                                <span
                                    class="font-kalam text-2xl
                                    font-bold text-floofers-dark">

                                    Total

                                </span>

                                <span class="text-2xl font-bold
                                    text-floofers-pink">

                                    £{{ number_format($subtotal, 2) }}

                                </span>

                            </div>

                        </div>

                        {{-- DEMONSTRATION NOTICE --}}
                        <div
                            class="mt-6 flex items-start gap-3
                            rounded-xl border border-pink-100
                            bg-floofers-surface p-4">

                            <i class="fa-solid fa-circle-info mt-0.5
                                text-floofers-pink"
                                aria-hidden="true"></i>

                            <div>

                                <p
                                    class="mb-1 text-sm font-semibold
                                    text-floofers-dark">

                                    Demo Checkout

                                </p>

                                <p class="text-xs leading-relaxed
                                    text-gray-600">

                                    Floofers is a demonstration store.
                                    No payment will be taken and no
                                    physical products will be dispatched.

                                </p>

                            </div>

                        </div>

                        {{-- PLACE ORDER --}}
                        <button type="submit" form="checkout-form"
                            class="mt-6 inline-flex w-full cursor-pointer
                                items-center justify-center gap-3
                                rounded-xl bg-floofers-pink
                                px-4 py-4 font-kalam text-xl font-bold
                                leading-none text-white transition-colors
                                hover:bg-pink-600">

                            <i class="fa-solid fa-basket-shopping text-base" aria-hidden="true"></i>

                            <span class="relative top-[2px]">

                                PLACE ORDER

                            </span>

                        </button>

                        {{-- RETURN TO CRATE --}}
                        <a href="{{ route('crate.index') }}"
                            class="mt-5 flex items-center justify-center
                                gap-2 text-sm font-medium text-gray-500
                                transition-colors hover:text-floofers-pink">

                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>

                            Return to Crate

                        </a>

                    </div>

                </aside>

            </div>

        </div>

    </section>

@endsection
