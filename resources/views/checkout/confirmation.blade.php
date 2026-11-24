@extends('layouts.app')

@section('title', 'Order Confirmation | Floofers')

@section('content')

    <section class="relative overflow-hidden bg-floofers-surface">

        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl"></div>

        <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>

        <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-4 pt-28 pb-12 sm:px-6 lg:pt-40 lg:pb-16">

            {{-- CONFIRMATION HEADING --}}
            <div class="mb-8 text-center">

                <div
                    class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full border border-floofers-pink/20 bg-floofers-pink/10 text-3xl text-floofers-pink">

                    <i class="fa-solid fa-paw" aria-hidden="true"></i>

                </div>

                <h1 class="font-kalam text-4xl font-bold text-floofers-dark lg:text-5xl">
                    Order received!
                </h1>

            </div>

            {{-- ORDER CONFIRMATION CARD --}}
            <div class="rounded-3xl border border-floofers-pink/30 bg-white p-5 shadow-sm sm:p-8">

                {{-- ORDER DETAILS --}}
                <div class="mb-6 flex items-center justify-between gap-4 border-b border-floofers-pink/15 pb-5">

                    <div>
                        <p class="text-xs font-medium text-gray-500 sm:text-sm">
                            Order number
                        </p>

                        <p class="mt-1 text-xl font-bold text-floofers-dark">
                            #{{ $order->id }}
                        </p>
                    </div>

                    <div class="text-right">

                        <p class="mb-1 text-xs font-medium text-gray-500 sm:text-sm">
                            Status
                        </p>

                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-floofers-pink/10 px-3 py-1.5 text-xs font-semibold text-floofers-pink sm:text-sm">

                            <span class="h-2 w-2 rounded-full bg-floofers-pink"></span>

                            {{ ucfirst($order->order_status) }}

                        </span>

                    </div>

                </div>

                {{-- ORDER ITEMS --}}
                <h2 class="mb-3 font-kalam text-2xl font-bold text-floofers-dark sm:text-3xl">
                    Your goodies
                </h2>

                <div class="divide-y divide-floofers-pink/10">

                    @foreach ($order->items as $item)
                        @php
                            $variant = $item->productVariant;

                            $productName = $item->product_name ?? ($variant?->product?->product_name ?? 'Product');

                            $variantName = $item->variant_name ?? ($variant?->colour?->colour_name ?? 'Standard');

                            $imagePath = $variant?->variant_image;

                            $imageUrl = $imagePath
                                ? (str_starts_with($imagePath, 'variants/')
                                    ? Storage::url($imagePath)
                                    : asset($imagePath))
                                : null;

                            $lineTotal = $item->unit_price * $item->quantity;
                        @endphp

                        <div class="flex items-center gap-3 py-4 sm:gap-4">

                            {{-- PRODUCT IMAGE --}}
                            <div
                                class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-floofers-pink/15 bg-white sm:h-20 sm:w-20">

                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $productName }} - {{ $variantName }}"
                                        class="h-full w-full object-contain p-1" loading="lazy">
                                @else
                                    <i class="fa-solid fa-paw text-xl text-floofers-pink/40" aria-hidden="true"></i>
                                @endif

                            </div>

                            {{-- PRODUCT INFORMATION --}}
                            <div class="min-w-0 flex-1">

                                <p class="text-sm font-semibold leading-snug text-floofers-dark sm:text-base">
                                    {{ $productName }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                                    {{ $variantName }}
                                    × {{ $item->quantity }}
                                </p>

                            </div>

                            {{-- LINE TOTAL --}}
                            <p class="shrink-0 whitespace-nowrap text-sm font-bold text-floofers-dark sm:text-base">
                                £{{ number_format($lineTotal, 2) }}
                            </p>

                        </div>
                    @endforeach

                </div>

                {{-- ORDER TOTAL --}}
                <div class="mt-4 border-t-2 border-floofers-pink/30 pt-5">

                    <div class="flex items-center justify-between gap-4">

                        <span class="text-lg font-bold text-floofers-dark">
                            Order total
                        </span>

                        <span class="text-2xl font-bold text-floofers-pink">
                            £{{ number_format($order->total_amount, 2) }}
                        </span>

                    </div>

                </div>


                {{-- ACTION BUTTONS --}}
                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <a href="{{ route('account.index') }}"
                        class="flex min-h-12 items-center justify-center gap-2 rounded-xl bg-floofers-pink px-5 py-3 text-center font-kalam text-lg font-bold text-white transition hover:opacity-90">

                        <i class="fa-regular fa-user text-sm" aria-hidden="true"></i>

                        MY ACCOUNT

                    </a>

                    <a href="{{ route('products.index') }}"
                        class="flex min-h-12 items-center justify-center gap-2 rounded-xl border-2 border-floofers-pink px-5 py-3 text-center font-kalam text-lg font-bold text-floofers-pink transition hover:bg-floofers-pink/5">

                        CONTINUE SHOPPING

                    </a>

                </div>

            </div>

        </div>

    </section>

@endsection
