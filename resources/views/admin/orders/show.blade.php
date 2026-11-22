@extends('layouts.admin')
@section('title', 'Order #' . $order->id . ' | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">




        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-6 mb-8">

            {{-- ORDER DETAILS --}}
            <div>
                <h1 class="text-4xl font-bold tracking-tight">
                    Order #{{ $order->id }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Placed {{ $order->created_at->format('d F Y, H:i') }}
                </p>
            </div>

            {{-- RIGHT-HAND CONTROLS --}}
            <div class="flex flex-col items-end gap-5">

                {{-- BACK TO DASHBOARD --}}
                <a href="{{ route('admin.index') }}"
                    class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                    ← Back to Dashboard
                </a>

                {{-- ORDER STATUS --}}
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

            </div>

        </div>


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ORDER ITEMS --}}
            <div class="lg:col-span-2">

                <div class="border border-gray-200 rounded-xl p-6">

                    <h2 class=" text-2xl font-bold mb-6">
                        Items Ordered
                    </h2>

                    @foreach ($order->items as $item)
                        <div class="flex justify-between gap-4 py-4 border-b border-gray-100">

                            <div>
                                <p class="font-semibold">
                                    {{ $item->product_name ?? ($item->productVariant?->product?->product_name ?? 'Product unavailable') }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Colour:
                                    {{ $item->variant_name ?? ($item->productVariant?->colour?->colour_name ?? ($item->productVariant && $item->productVariant->colour_id === null ? 'Standard' : 'Unknown')) }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Quantity: {{ $item->quantity }}
                                    × £{{ number_format($item->unit_price, 2) }}
                                </p>
                            </div>

                            <p class="font-bold whitespace-nowrap">
                                £{{ number_format($item->unit_price * $item->quantity, 2) }}
                            </p>

                        </div>
                    @endforeach

                    <div class="flex justify-between items-center mt-6">

                        <span class="text-lg font-semibold">
                            Order Total
                        </span>

                        <span class="text-2xl font-bold">
                            £{{ number_format($order->total_amount, 2) }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- CUSTOMER DETAILS --}}
            <div class="space-y-6">

                <div class="border border-gray-200 rounded-xl p-6">

                    <h2 class="text-2xl font-bold mb-4">
                        Customer
                    </h2>

                    <p class="font-semibold">
                        {{ $order->user?->name ?? 'Unknown customer' }}
                    </p>

                    <p class="text-sm text-gray-600 mt-2">
                        {{ $order->user?->email }}
                    </p>

                </div>

                {{-- DELIVERY ADDRESS --}}
                <div class="border border-gray-200 rounded-xl p-6">

                    <h2 class="text-2xl font-bold mb-4">
                        Delivery Address
                    </h2>

                    @if ($order->address)
                        <p class="text-sm text-gray-600">
                            {{ $order->address->address_line_1 ?? '' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            {{ $order->address->city ?? '' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            {{ $order->address->postcode ?? '' }}
                        </p>
                    @else
                        <p class="text-gray-500">
                            No delivery address available.
                        </p>
                    @endif

                </div>

            </div>

        </div>


        {{-- ORDER MANAGEMENT --}}
        <div class="mt-10 bg-white border border-gray-200 rounded-xl shadow-sm p-6" x-data="{ showCancelModal: false }">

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
                <div class="flex flex-wrap items-center justify-between gap-6">

                    {{-- HEADING --}}
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Order Management
                        </h2>

                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="flex flex-wrap items-center gap-3">

                        {{-- DISPATCH ORDER --}}
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="order_status" value="dispatched">

                            <button type="submit"
                                class="inline-flex items-center gap-2
                            bg-green-50 text-green-700
                            hover:bg-green-100
                            px-5 py-3 rounded-xl font-semibold
                            text-sm transition-colors cursor-pointer">

                                <span aria-hidden="true">✓</span>
                                Mark as Dispatched

                            </button>
                        </form>

                        {{-- OPEN CANCEL MODAL --}}
                        <button type="button" @click="showCancelModal = true"
                            class="inline-flex items-center gap-2
                        bg-red-50 text-red-700
                        hover:bg-red-100
                        px-5 py-3 rounded-xl font-semibold
                        text-sm transition-colors cursor-pointer">

                            <span aria-hidden="true">✕</span>
                            Cancel Order

                        </button>

                    </div>

                </div>

                {{-- CANCEL ORDER CONFIRMATION MODAL --}}
                <template x-teleport="body">
                    <div x-show="showCancelModal" x-cloak @keydown.escape.window="showCancelModal = false"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">

                        <div @click.outside="showCancelModal = false" role="dialog" aria-modal="true"
                            aria-labelledby="cancel-order-modal-title"
                            class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">

                            {{-- WARNING ICON --}}
                            <div
                                class="w-12 h-12 rounded-full bg-red-50 text-red-600
                        flex items-center justify-center mb-5">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 001.73 3h16.9a2 2 0 001.73-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                </svg>

                            </div>

                            {{-- MODAL TITLE --}}
                            <h2 id="cancel-order-modal-title" class="text-2xl font-bold text-gray-900 mb-3">
                                Cancel Order #{{ $order->id }}?
                            </h2>

                            {{-- MODAL DESCRIPTION --}}
                            <p class="text-gray-600 leading-relaxed mb-8">
                                Are you sure you want to cancel this order?

                                The purchased quantities will be returned
                                to inventory, and the order will be marked
                                as cancelled.

                                This action cannot be reversed.
                            </p>

                            {{-- MODAL ACTIONS --}}
                            <div class="flex justify-end gap-3">

                                <button type="button" @click="showCancelModal = false"
                                    class="px-5 py-2.5 rounded-xl bg-gray-100
                                text-gray-700 font-semibold hover:bg-gray-200
                                transition-colors cursor-pointer">
                                    Keep Order
                                </button>

                                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="order_status" value="cancelled">

                                    <button type="submit"
                                        class="px-5 py-2.5 rounded-xl bg-red-600
                                    text-white font-semibold hover:bg-red-700
                                    transition-colors cursor-pointer">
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
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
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
