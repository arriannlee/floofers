@extends('layouts.admin')

@section('title', 'Admin Dashboard | Floofers')

@section('content')

    <section class="mx-auto max-w-7xl px-4 pt-28 pb-12 sm:px-6 lg:pt-32 lg:pb-20">
        {{-- DASHBOARD HEADER --}}
        <div class="mb-6 lg:mb-10">

            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-pink-600">
                Dashboard Overview
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl lg:text-4xl">

                @php
                    $hour = now()->hour;
                @endphp

                @if ($hour < 12)
                    Good morning,
                @elseif ($hour < 17)
                    Good afternoon,
                @else
                    Good evening,
                @endif

                <span class="block sm:inline">
                    Floofers Admin!
                </span>

            </h1>

        </div>

        {{-- DASHBOARD STATISTICS --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-6">

            {{-- TOTAL ORDERS --}}
            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm lg:p-6">

                <p class="mb-3 text-xs font-medium text-gray-500 sm:text-sm">
                    Total Orders
                </p>

                <p class="text-2xl font-bold tracking-tight text-gray-900 lg:text-3xl">
                    {{ $totalOrders }}
                </p>

            </div>

            {{-- ORDER VALUE --}}
            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm lg:p-6">

                <p class="mb-3 text-xs font-medium text-gray-500 sm:text-sm">
                    Order Value
                </p>

                <p class="break-words text-2xl font-bold tracking-tight text-gray-900 lg:text-3xl">
                    £{{ number_format($totalOrderValue, 2) }}
                </p>

            </div>

            {{-- TOTAL PRODUCTS --}}
            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm lg:p-6">

                <p class="mb-3 text-xs font-medium text-gray-500 sm:text-sm">
                    Total Products
                </p>

                <p class="text-2xl font-bold tracking-tight text-gray-900 lg:text-3xl">
                    {{ $totalProducts }}
                </p>

            </div>

            {{-- LOW STOCK --}}
            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 shadow-sm lg:p-6">

                <p class="mb-3 text-xs font-medium text-gray-500 sm:text-sm">
                    Low Stock Variants
                </p>

                <p @class([
                    'text-2xl font-bold tracking-tight lg:text-3xl',
                    'text-pink-600' => $lowStockVariants > 0,
                    'text-gray-900' => $lowStockVariants == 0,
                ])>
                    {{ $lowStockVariants }}
                </p>

            </div>

        </div>

        {{-- RECENT ORDERS --}}
        <div class="mt-8 lg:mt-12">

            {{-- SECTION HEADER --}}
            <div class="mb-4 flex items-center justify-between gap-3 lg:mb-6">

                <h2 class="text-xl font-bold tracking-tight text-gray-900 sm:text-2xl lg:text-3xl">
                    Recent Orders
                </h2>

                <a href="{{ route('admin.orders.index') }}"
                    class="inline-flex shrink-0 items-center gap-2 text-xs font-semibold text-pink-600 transition-colors hover:text-pink-700 sm:text-sm">

                    <span class="sm:hidden">
                        View All
                    </span>

                    <span class="hidden sm:inline">
                        View All Orders
                    </span>

                    <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>

                </a>

            </div>

            {{-- MOBILE AND TABLET ORDER LIST --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm xl:hidden">

                <div class="divide-y divide-gray-100">

                    @forelse ($recentOrders as $order)
                        <a href="{{ route('admin.orders.show', $order) }}" aria-label="View order #{{ $order->id }}"
                            class="block p-4 transition-colors hover:bg-pink-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-pink-500 sm:p-5">

                            <div class="flex items-start justify-between gap-3">

                                {{-- ORDER INFORMATION --}}
                                <div class="min-w-0 flex-1">

                                    <p class="mb-1 text-xs font-semibold text-pink-600 sm:text-sm">
                                        Order #{{ $order->id }}
                                    </p>

                                    <p class="break-words text-sm font-semibold text-gray-900 sm:text-base">
                                        {{ $order->user?->name ?? 'Unknown customer' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                                        {{ $order->created_at->format('d M Y') }}
                                    </p>

                                </div>

                                {{-- ORDER TOTAL AND STATUS --}}
                                <div class="shrink-0 text-right">

                                    <p class="text-sm font-bold text-gray-900 sm:text-base">
                                        £{{ number_format($order->total_amount, 2) }}
                                    </p>

                                    <span @class([
                                        'mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium',
                                        'bg-yellow-50 text-yellow-700' => $order->order_status === 'pending',
                                        'bg-green-50 text-green-700' => $order->order_status === 'dispatched',
                                        'bg-red-50 text-red-700' => $order->order_status === 'cancelled',
                                        'bg-gray-100 text-gray-700' => !in_array($order->order_status, [
                                            'pending',
                                            'dispatched',
                                            'cancelled',
                                        ]),
                                    ])>

                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                        {{ ucfirst($order->order_status) }}

                                    </span>

                                </div>

                                {{-- VIEW ORDER ICON --}}
                                <div class="self-center text-gray-400">

                                    <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>

                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="px-6 py-10 text-center">

                            <div
                                class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">

                                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>

                            </div>

                            <p class="font-semibold text-gray-900">
                                No orders yet
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                New orders will appear here.
                            </p>

                        </div>
                    @endforelse

                </div>

            </div>

            {{-- DESKTOP ORDER TABLE --}}
            <div class="hidden overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm xl:block">

                <table class="w-full text-left text-sm">

                    <thead class="border-b border-gray-200 bg-gray-50">

                        <tr>

                            <th scope="col" class="px-5 py-4 font-semibold text-gray-700">
                                Order
                            </th>

                            <th scope="col" class="px-5 py-4 font-semibold text-gray-700">
                                Customer
                            </th>

                            <th scope="col" class="px-5 py-4 font-semibold text-gray-700">
                                Date
                            </th>

                            <th scope="col" class="px-5 py-4 text-right font-semibold text-gray-700">
                                Total
                            </th>

                            <th scope="col" class="px-5 py-4 text-center font-semibold text-gray-700">
                                Status
                            </th>

                            <th scope="col" class="w-12 px-4 py-4">
                                <span class="sr-only">View order</span>
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($recentOrders as $order)
                            <tr class="group relative cursor-pointer transition-colors hover:bg-pink-50">

                                {{-- ORDER NUMBER --}}
                                <td class="whitespace-nowrap px-5 py-4 font-semibold">

                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        aria-label="View order #{{ $order->id }}"
                                        class="text-pink-600 after:absolute after:inset-0 focus:outline-none focus-visible:after:ring-2 focus-visible:after:ring-inset focus-visible:after:ring-pink-500 group-hover:underline">

                                        #{{ $order->id }}

                                    </a>

                                </td>

                                {{-- CUSTOMER --}}
                                <td class="px-5 py-4 font-medium text-gray-900">

                                    {{ $order->user?->name ?? 'Unknown customer' }}

                                </td>

                                {{-- DATE --}}
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">

                                    {{ $order->created_at->format('d M Y') }}

                                </td>

                                {{-- TOTAL --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-gray-900">

                                    £{{ number_format($order->total_amount, 2) }}

                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4 text-center">

                                    <span @class([
                                        'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-xs font-medium',
                                        'bg-yellow-50 text-yellow-700' => $order->order_status === 'pending',
                                        'bg-green-50 text-green-700' => $order->order_status === 'dispatched',
                                        'bg-red-50 text-red-700' => $order->order_status === 'cancelled',
                                        'bg-gray-100 text-gray-700' => !in_array($order->order_status, [
                                            'pending',
                                            'dispatched',
                                            'cancelled',
                                        ]),
                                    ])>

                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                        {{ ucfirst($order->order_status) }}

                                    </span>

                                </td>

                                {{-- VIEW ORDER ICON --}}
                                <td class="px-4 py-4 text-right text-gray-400 group-hover:text-pink-600">

                                    <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-12 text-center">

                                    <div
                                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">

                                        <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>

                                    </div>

                                    <p class="font-semibold text-gray-900">
                                        No orders yet
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        New orders will appear here.
                                    </p>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
