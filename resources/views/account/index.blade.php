@extends('layouts.app')

@section('title', 'My Account | Floofers')

@section('content')

    <section class="relative overflow-hidden bg-floofers-surface">

        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl"></div>

        <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>

        <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl"></div>

        <div class="relative z-10 mx-auto max-w-5xl px-4 pt-28 pb-12 sm:px-6 lg:pt-40 lg:pb-20">

            {{-- WELCOME HEADER --}}
            <div class="mb-8 text-center lg:mb-10 lg:text-left">

                <div class="mb-4 flex items-center justify-center gap-3 lg:justify-start">

                    <h1 class="font-kalam text-3xl font-bold text-floofers-dark sm:text-4xl lg:text-5xl">
                        Welcome to Your
                        <span class="text-floofers-pink">Pack!</span>
                    </h1>

                </div>

                <p class="text-sm leading-relaxed text-gray-500 sm:text-base">
                    Hello, <span class="font-semibold text-floofers-pink">{{ $user->name }}</span>!
                    Manage your account and keep track of your Floofers goodies.
                </p>

            </div>

            {{-- ACCOUNT OVERVIEW --}}
            <div class="mb-10 grid grid-cols-1 gap-4 md:grid-cols-2 lg:mb-12 lg:gap-6">

                {{-- ACCOUNT DETAILS --}}
                <div class="min-w-0 rounded-2xl border border-floofers-pink/30 bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 flex items-center gap-3">


                        <h2 class="font-kalam text-2xl font-bold text-floofers-dark">
                            My Details
                        </h2>

                    </div>

                    <div class="space-y-4">

                        <div>
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Name
                            </p>

                            <p class="break-words font-semibold text-floofers-dark">
                                {{ $user->name }}
                            </p>
                        </div>

                        <div class="border-t border-floofers-pink/10 pt-4">

                            <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Email Address
                            </p>

                            <p class="break-all font-semibold text-floofers-dark">
                                {{ $user->email }}
                            </p>

                        </div>

                    </div>

                </div>

                {{-- ORDER SUMMARY --}}
                <div class="rounded-2xl border border-floofers-pink/30 bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 flex items-center gap-3">



                        <h2 class="font-kalam text-2xl font-bold text-floofers-dark">
                            My Orders
                        </h2>

                    </div>

                    <div class="flex items-center gap-5">

                        <p class="text-5xl font-bold text-floofers-pink">
                            {{ $orders->count() }}
                        </p>

                        <div>

                            <p class="font-semibold text-floofers-dark">
                                {{ $orders->count() === 1 ? 'Order placed' : 'Orders placed' }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Fabulous goodies for your furry friends.
                            </p>

                        </div>

                    </div>

                    <a href="#order-history"
                        class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-floofers-pink hover:underline">
                        View order history

                        <i class="fa-solid fa-arrow-down text-xs" aria-hidden="true"></i>

                    </a>

                </div>

            </div>

            {{-- ORDER HISTORY --}}
            <div id="order-history" class="mb-10 scroll-mt-32">

                <div class="mb-5 flex items-center justify-between gap-3">

                    <h2 class="font-kalam text-2xl font-bold text-floofers-dark sm:text-3xl">
                        Order <span class="text-floofers-pink">History</span>
                    </h2>

                    <span
                        class="shrink-0 rounded-full border border-floofers-pink/20 bg-white px-3 py-1 text-xs font-semibold text-floofers-pink">
                        {{ $orders->count() }} {{ $orders->count() === 1 ? 'order' : 'orders' }}
                    </span>

                </div>

                <div class="space-y-3">

                    @forelse ($orders as $order)
                        @php
                            $statusClasses = match (strtolower($order->order_status)) {
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'dispatched', 'shipped' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                'completed', 'delivered' => 'bg-green-50 text-green-700 border-green-200',
                                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-gray-50 text-gray-600 border-gray-200',
                            };
                        @endphp

                        {{-- ORDER CARD --}}
                        <div class="rounded-2xl border border-floofers-pink/25 bg-white p-4 shadow-sm sm:p-6">

                            <div class="flex items-center justify-between gap-3">

                                {{-- ORDER INFORMATION --}}
                                <div class="flex min-w-0 items-center gap-3 sm:gap-4">

                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-floofers-pink/10 text-floofers-pink sm:h-12 sm:w-12">

                                        <i class="fa-solid fa-box" aria-hidden="true"></i>

                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-kalam text-lg font-bold text-floofers-dark sm:text-xl">
                                            Order #{{ $order->id }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                                            {{ $order->created_at->format('d M Y') }}
                                        </p>

                                    </div>

                                </div>

                                {{-- ORDER TOTAL AND STATUS --}}
                                <div class="shrink-0 text-right">

                                    <p class="text-lg font-bold text-floofers-pink sm:text-xl">
                                        £{{ number_format($order->total_amount, 2) }}
                                    </p>

                                    <span
                                        class="mt-2 inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold capitalize {{ $statusClasses }}">

                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                        {{ $order->order_status }}

                                    </span>

                                </div>

                            </div>

                        </div>

                    @empty

                        {{-- EMPTY ORDER HISTORY --}}
                        <div
                            class="rounded-3xl border border-floofers-pink/30 bg-white px-6 py-10 text-center shadow-sm sm:py-14">

                            <div
                                class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-floofers-pink/10 text-3xl text-floofers-pink">

                                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>

                            </div>

                            <h3 class="font-kalam text-2xl font-bold text-floofers-dark">
                                No goodies yet!
                            </h3>

                            <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-gray-500 sm:text-base">
                                Your pack hasn't placed any orders yet.
                                Let's find something fabulous for your furry friend!
                            </p>

                            <a href="{{ route('products.index') }}"
                                class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-floofers-pink px-6 py-3.5 font-kalam text-lg font-bold text-white transition hover:opacity-90 sm:w-auto">

                                EXPLORE THE SHOP

                            </a>

                        </div>
                    @endforelse

                </div>

            </div>

            {{-- ACCOUNT ACTIONS --}}
            <div
                class="flex flex-col gap-3 border-t border-floofers-pink/20 pt-6 sm:flex-row sm:items-center sm:justify-between">

                {{-- CONTINUE SHOPPING --}}
                <a href="{{ route('products.index') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-xl bg-floofers-pink px-6 py-3.5 font-kalam text-lg font-bold text-white transition hover:opacity-90 sm:w-auto">

                    CONTINUE SHOPPING

                </a>

                {{-- LOGOUT --}}
                <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">

                    @csrf

                    <button type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-floofers-pink bg-white px-6 py-3 font-kalam text-lg font-bold text-floofers-pink transition hover:bg-floofers-pink/5">

                        <i class="fa-solid fa-right-from-bracket text-sm" aria-hidden="true"></i>

                        LOG OUT

                    </button>

                </form>

            </div>

        </div>

    </section>

@endsection
