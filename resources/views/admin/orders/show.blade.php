@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-40 pb-12">

        {{-- BACK TO DASHBOARD --}}
        <a href="{{ route('admin.index') }}"
            class="inline-flex items-center gap-2 text-gray-600 hover:text-pink-500 transition-colors mb-8">
            ← Back to Dashboard
        </a>

        {{-- ORDER HEADER --}}
        <div class="flex flex-wrap justify-between items-center gap-4 mb-10">

            <div>
                <h1 class="font-['Kalam'] text-4xl font-bold">
                    Order #{{ $order->id }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Placed {{ $order->created_at->format('d F Y, H:i') }}
                </p>
            </div>

            <span
                class="px-4 py-2 rounded-full text-sm font-semibold
            {{ $order->order_status === 'pending'
                ? 'bg-yellow-50 text-yellow-700'
                : ($order->order_status === 'dispatched'
                    ? 'bg-green-50 text-green-700'
                    : 'bg-red-50 text-red-700') }}">

                {{ ucfirst($order->order_status) }}

            </span>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ORDER ITEMS --}}
            <div class="lg:col-span-2">

                <div class="border border-gray-200 rounded-xl p-6">

                    <h2 class="font-['Kalam'] text-2xl font-bold mb-6">
                        Items Ordered
                    </h2>

                    @foreach ($order->items as $item)
                        <div class="flex justify-between gap-4 py-4 border-b border-gray-100">

                            <div>
                                <p class="font-semibold">
                                    {{ $item->productVariant?->product?->product_name ?? 'Product unavailable' }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Colour:
                                    {{ $item->productVariant?->colour?->colour_name ?? 'Unknown' }}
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

                    <h2 class="font-['Kalam'] text-2xl font-bold mb-4">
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

                    <h2 class="font-['Kalam'] text-2xl font-bold mb-4">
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
        <div class="mt-10 border border-gray-200 rounded-xl p-6">

            <h2 class="font-['Kalam'] text-2xl font-bold mb-4">
                Order Management
            </h2>

            @if (session('success'))
                <p class="mb-4 text-green-700">
                    {{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <p class="mb-4 text-red-600">
                    {{ $errors->first() }}
                </p>
            @endif

            @if ($order->order_status === 'pending')
                <p class="text-gray-600 mb-6">
                    Choose how to process this order.
                </p>

                <div class="flex flex-wrap gap-4">

                    {{-- DISPATCH ORDER --}}
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="order_status" value="dispatched">

                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-xl cursor-pointer transition-colors">
                            Mark as Dispatched
                        </button>
                    </form>

                    {{-- CANCEL ORDER --}}
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                        onsubmit="return confirm('Cancel this order and restore its stock?');">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="order_status" value="cancelled">

                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl cursor-pointer transition-colors">
                            Cancel Order
                        </button>
                    </form>

                </div>
            @else
                <p class="text-gray-600">
                    This order is {{ $order->order_status }}.
                    No further status changes are available.
                </p>
            @endif

        </div>

    </section>

@endsection
