@extends('layouts.app')

@section('title', 'Order Confirmation | Floofers')

@section('content')
    <div class="max-w-3xl mx-auto px-6" style="padding-top: 112px; padding-bottom: 120px;">

        <div class="text-center mb-10">
            <div class="text-5xl mb-5">🐾</div>

            <h1 class="font-kalam font-bold text-5xl text-floofers-dark">
                Order received!
            </h1>

            <p class="text-gray-500 mt-4">
                Your Floofers test order has been recorded.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">

            <div class="flex justify-between mb-6">
                <div>
                    <p class="text-sm text-gray-500">Order number</p>
                    <p class="font-bold">#{{ $order->id }}</p>
                </div>

                <div class="text-right">
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-semibold text-floofers-pink">
                        {{ ucfirst($order->order_status) }}
                    </p>
                </div>
            </div>

            <h2 class="font-kalam font-bold text-3xl mb-5">
                Your goodies
            </h2>

            @foreach ($order->items as $item)
                <div class="flex justify-between gap-4 py-4 border-b border-gray-100">
                    <div>
                        <p class="font-semibold">
                            {{ $item->productVariant->product->product_name }}
                        </p>
                        <p class="text-sm text-gray-500">
                            {{ $item->productVariant->colour->colour_name }}
                            × {{ $item->quantity }}
                        </p>
                    </div>

                    <p class="font-semibold">
                        £{{ number_format($item->unit_price * $item->quantity, 2) }}
                    </p>
                </div>
            @endforeach

            <div class="flex justify-between font-bold text-xl mt-6">
                <span>Order total</span>
                <span class="text-floofers-pink">
                    £{{ number_format($order->total_amount, 2) }}
                </span>
            </div>

            <p class="text-sm text-gray-500 mt-3">
                Test order only. No payment has been collected.
                Delivery charges are not included.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('account.index') }}"
                    class="bg-floofers-pink text-white px-6 py-3 rounded-xl font-semibold">
                    My account
                </a>

                <a href="{{ route('products.index') }}" class="border border-gray-300 px-6 py-3 rounded-xl font-semibold">
                    Continue shopping
                </a>
            </div>

        </div>
    </div>
@endsection
