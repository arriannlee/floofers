@extends('layouts.admin')

@section('title', 'Order #' . $order->id . ' | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-28 lg:pt-32 pb-20">

        {{-- PAGE HEADER --}}
        <div class="mb-6 lg:mb-8">

            <a href="{{ route('admin.orders.index') }}"
                class="inline-block text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors mb-4">
                ← Back to Orders
            </a>

            <div class="flex items-start justify-between gap-4">

                <div class="min-w-0">
                    <h1 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">
                        Order #{{ $order->id }}
                    </h1>

                    <p class="text-sm lg:text-base text-gray-500 mt-2">
                        Placed {{ $order->created_at->format('d F Y, H:i') }}
                    </p>
                </div>

                {{-- ORDER STATUS --}}
                <span @class([
                    'shrink-0 inline-block px-3 py-1 rounded-full text-sm font-medium',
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

            </div>
        </div>

        {{-- ORDER CONTENT --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 items-start gap-4 lg:gap-6">

            {{-- ORDER ITEMS --}}
            <div class="min-w-0 lg:col-span-2">

                <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 shadow-sm">

                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 mb-4 lg:mb-6">
                        Items Ordered
                    </h2>

                    <div class="divide-y divide-gray-100">

                        @foreach ($order->items as $item)
                            <div class="flex items-start justify-between gap-3 lg:gap-4 py-4">

                                <div class="min-w-0">

                                    <p class="font-semibold text-sm sm:text-base text-gray-900">
                                        {{ $item->product_name ?? ($item->productVariant?->product?->product_name ?? 'Product unavailable') }}
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Colour:
                                        {{ $item->variant_name ?? ($item->productVariant?->colour?->colour_name ?? ($item->productVariant && $item->productVariant->colour_id === null ? 'Standard' : 'Unknown')) }}
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Quantity: {{ $item->quantity }}
                                        × £{{ number_format($item->unit_price, 2) }}
                                    </p>

                                </div>

                                <p class="shrink-0 font-bold text-sm sm:text-base whitespace-nowrap text-gray-900">
                                    £{{ number_format($item->unit_price * $item->quantity, 2) }}
                                </p>

                            </div>
                        @endforeach

                    </div>

                    {{-- ORDER TOTAL --}}
                    <div class="flex justify-between items-center gap-4 border-t border-gray-200 mt-2 pt-5">

                        <span class="text-base lg:text-lg font-semibold">
                            Order Total
                        </span>

                        <span class="text-xl lg:text-2xl font-bold text-gray-900">
                            £{{ number_format($order->total_amount, 2) }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- CUSTOMER AND DELIVERY DETAILS --}}
            <div class="min-w-0 space-y-4 lg:space-y-6">

                {{-- CUSTOMER --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 shadow-sm">

                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 mb-4">
                        Customer
                    </h2>

                    <p class="font-semibold break-words">
                        {{ $order->user?->name ?? 'Unknown customer' }}
                    </p>

                    <p class="text-sm text-gray-600 mt-2 break-all">
                        {{ $order->user?->email }}
                    </p>

                </div>

                {{-- DELIVERY ADDRESS --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 lg:p-6 shadow-sm">

                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 mb-4">
                        Delivery Address
                    </h2>

                    @if ($order->address)

                        <div class="text-sm text-gray-600 leading-relaxed">

                            <p>{{ $order->address->address_line_1 ?? '' }}</p>

                            @if ($order->address->address_line_2)
                                <p>{{ $order->address->address_line_2 }}</p>
                            @endif

                            <p>{{ $order->address->town_city ?? '' }}</p>

                            @if ($order->address->county)
                                <p>{{ $order->address->county }}</p>
                            @endif

                            <p>{{ $order->address->postcode ?? '' }}</p>

                            @if ($order->address->country)
                                <p>{{ $order->address->country }}</p>
                            @endif

                        </div>
                    @else
                        <p class="text-sm text-gray-500">
                            No delivery address available.
                        </p>

                    @endif

                </div>

            </div>

        </div>

        {{-- ORDER MANAGEMENT --}}
        <div class="mt-4 lg:mt-6 bg-white border border-gray-200 rounded-xl shadow-sm p-5 lg:p-6" x-data="{ showCancelModal: false }">

            {{-- FEEDBACK MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-floofers-pink/30 bg-floofers-pink/10 px-4 py-3 text-sm font-medium text-floofers-dark"
                    role="status">

                    {{ session('success') }}

                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">

                    {{ $errors->first() }}

                </div>
            @endif

            @if ($order->order_status === 'pending')
                {{-- MANAGEMENT ACTIONS --}}
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900">
                        Order Management
                    </h2>

                    <div class="flex flex-col sm:flex-row gap-3">

                        {{-- DISPATCH ORDER --}}
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">

                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="order_status" value="dispatched">

                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center bg-green-50 text-green-700 hover:bg-green-100 px-5 py-3 rounded-xl font-semibold text-sm transition-colors cursor-pointer">

                                Mark as Dispatched

                            </button>

                        </form>

                        {{-- OPEN CANCEL MODAL --}}
                        <button type="button" @click="showCancelModal = true"
                            class="w-full sm:w-auto inline-flex items-center justify-center bg-red-50 text-red-700 hover:bg-red-100 px-5 py-3 rounded-xl font-semibold text-sm transition-colors cursor-pointer">

                            Cancel Order

                        </button>

                    </div>

                </div>

                {{-- CANCEL ORDER CONFIRMATION MODAL --}}
                <template x-teleport="body">

                    <div x-show="showCancelModal" x-cloak @keydown.escape.window="showCancelModal = false"
                        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 p-4">

                        <div @click.outside="showCancelModal = false" role="dialog" aria-modal="true"
                            aria-labelledby="cancel-order-modal-title"
                            class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-5 sm:p-8 max-h-[90dvh] overflow-y-auto">

                            {{-- MODAL TITLE --}}
                            <h2 id="cancel-order-modal-title" class="text-xl sm:text-2xl font-bold text-gray-900 mb-3">

                                Cancel Order #{{ $order->id }}?

                            </h2>

                            {{-- MODAL DESCRIPTION --}}
                            <p class="text-sm sm:text-base text-gray-600 leading-relaxed mb-6">

                                Are you sure you want to cancel this order?

                                @if ($order->stock_deducted)
                                    The purchased quantities will be returned
                                    to inventory, and the order will be marked
                                    as cancelled.
                                @else
                                    The order will be marked as cancelled. No
                                    stock will be returned, because none was
                                    recorded as deducted for this order.
                                @endif

                                This action cannot be reversed.

                            </p>

                            {{-- MODAL ACTIONS --}}
                            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                                <button type="button" @click="showCancelModal = false"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold text-sm hover:bg-gray-200 transition-colors cursor-pointer">

                                    Keep Order

                                </button>

                                <form action="{{ route('admin.orders.status', $order) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="order_status" value="cancelled">

                                    <button type="submit"
                                        class="w-full sm:w-auto px-5 py-3 rounded-xl bg-red-600 text-white font-semibold text-sm hover:bg-red-700 transition-colors cursor-pointer">

                                        Cancel Order

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </template>
            @else
                {{-- COMPLETED / CANCELLED ORDER --}}
                <div>

                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 mb-2">
                        Order Management
                    </h2>

                    <p class="text-gray-500 text-sm">
                        This order is {{ $order->order_status }}.
                        No further status changes are available.
                    </p>

                </div>
            @endif

        </div>

    </section>

@endsection
