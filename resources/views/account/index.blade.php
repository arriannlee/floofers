@extends('layouts.app')

@section('title', 'My Account | Floofers')

@section('content')

    <section class="max-w-5xl mx-auto px-6 pt-40 pb-24">

        <div class="mb-10">
            <h1 class="font-['Kalam'] text-4xl font-bold mb-3">
                Welcome to Your Pack!
            </h1>

            <p class="text-gray-500">
                Hello, {{ $user->name }}! Manage your account and orders here.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">

            {{-- ACCOUNT DETAILS --}}
            <div class="border border-gray-200 rounded-2xl p-6">
                <h2 class="text-xl font-bold mb-5">
                    My Details
                </h2>

                <p class="text-sm text-gray-500 mb-1">Name</p>
                <p class="font-semibold mb-4">{{ $user->name }}</p>

                <p class="text-sm text-gray-500 mb-1">Email</p>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="border border-gray-200 rounded-2xl p-6">
                <h2 class="text-xl font-bold mb-5">
                    My Orders
                </h2>

                <p class="text-4xl font-bold text-pink-500 mb-2">
                    {{ $orders->count() }}
                </p>

                <p class="text-gray-500">
                    Orders placed
                </p>
            </div>

        </div>

        {{-- ORDER HISTORY --}}
        <div class="mb-12">

            <h2 class="font-['Kalam'] text-3xl font-bold mb-6">
                Order History
            </h2>

            @forelse ($orders as $order)
                <div class="border border-gray-200 rounded-xl p-6 mb-4">

                    <div class="flex flex-wrap justify-between gap-4">

                        <div>
                            <p class="font-semibold">
                                Order #{{ $order->id }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $order->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="font-bold text-lg">
                                £{{ number_format($order->total_amount, 2) }}
                            </p>

                            <p class="text-sm text-gray-500 capitalize">
                                {{ $order->order_status }}
                            </p>
                        </div>

                    </div>

                </div>

            @empty

                <div class="border border-gray-200 rounded-2xl p-10 text-center">

                    <p class="text-gray-500 mb-6">
                        Your pack hasn't placed any orders yet!
                    </p>

                    <a href="{{ route('products.index') }}"
                        class="inline-block bg-pink-500 hover:bg-pink-600 text-white font-semibold px-8 py-3 rounded-xl transition-colors">
                        EXPLORE THE SHOP
                    </a>

                </div>
            @endforelse

        </div>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="text-pink-600 font-semibold hover:underline cursor-pointer">
                Log out
            </button>
        </form>

    </section>

@endsection
