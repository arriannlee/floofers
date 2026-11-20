@extends('layouts.app')

@section('title', 'Admin Dashboard | Floofers')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-40 pb-12">



        <div class="flex items-center justify-between gap-6 mb-12">

            <!-- Admin Heading -->
            <h1 class="font-['Kalam'] text-4xl mt-6 font-bold">
                Floofers Admin
            </h1>

            <!-- Admin Actions -->
            <div class="flex items-center gap-3">

                <a href="{{ route('admin.inventory') }}"
                    class="inline-flex h-11 items-center gap-3 bg-pink-500 hover:bg-pink-600 text-white font-semibold px-6 rounded-xl transition-colors whitespace-nowrap">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    Manage Inventory
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="inline-flex h-11 items-center gap-3 border-2 border-pink-500 text-pink-500 hover:bg-pink-50 font-semibold px-6 rounded-xl transition-colors cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Log Out
                    </button>
                </form>

            </div>

        </div>



        {{-- DASHBOARD STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- TOTAL ORDERS --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <p class="text-sm text-gray-500 mb-3">
                    Total Orders
                </p>

                <p class="text-3xl font-bold text-gray-900">
                    {{ $totalOrders }}
                </p>
            </div>

            {{-- ORDER VALUE --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <p class="text-sm text-gray-500 mb-3">
                    Order Value
                </p>

                <p class="text-3xl font-bold text-gray-900">
                    £{{ number_format($totalOrderValue, 2) }}
                </p>
            </div>

            {{-- TOTAL PRODUCTS --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <p class="text-sm text-gray-500 mb-3">
                    Total Products
                </p>

                <p class="text-3xl font-bold text-gray-900">
                    {{ $totalProducts }}
                </p>
            </div>

            {{-- LOW STOCK --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <p class="text-sm text-gray-500 mb-3">
                    Low Stock Variants
                </p>

                <p class="text-3xl font-bold text-pink-600">
                    {{ $lowStockVariants }}
                </p>
            </div>

        </div>

        {{-- RECENT ORDERS --}}
        <div class="mt-12">

            <h2 class="font-['Kalam'] text-3xl font-bold mb-6">
                Recent Orders
            </h2>

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full min-w-[700px] text-left">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Order</th>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Date</th>
                            <th class="px-6 py-4 font-semibold">Total</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($recentOrders as $order)
                            <tr class="group relative hover:bg-pink-50 transition-colors cursor-pointer">

                                {{-- ORDER NUMBER AND STRETCHED LINK --}}
                                <td class="px-6 py-4 font-semibold">

                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        aria-label="View order #{{ $order->id }}"
                                        class="after:absolute after:inset-0 focus:outline-none focus-visible:after:ring-2 focus-visible:after:ring-pink-500">

                                        <span class="text-pink-600 group-hover:underline">
                                            #{{ $order->id }}
                                        </span>

                                    </a>

                                </td>

                                {{-- CUSTOMER --}}
                                <td class="px-6 py-4">
                                    {{ $order->user?->name ?? 'Unknown customer' }}
                                </td>

                                {{-- DATE --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                {{-- TOTAL --}}
                                <td class="px-6 py-4 font-semibold">
                                    £{{ number_format($order->total_amount, 2) }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">

                                    <span @class([
                                        'inline-block px-3 py-1 rounded-full text-sm font-medium',
                                        'bg-yellow-50 text-yellow-700' => $order->order_status === 'pending',
                                        'bg-green-50 text-green-700' => $order->order_status === 'dispatched',
                                        'bg-red-50 text-red-700' => $order->order_status === 'cancelled',
                                        'bg-gray-100 text-gray-700' => !in_array($order->order_status, [
                                            'pending',
                                            'dispatched',
                                            'cancelled',
                                        ]),
                                    ])>
                                        {{ ucfirst($order->order_status) }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No orders have been placed yet.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
