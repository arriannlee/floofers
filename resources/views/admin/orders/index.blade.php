@extends('layouts.admin')

@section('title', 'All Orders | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-28 pb-12 lg:pb-20">
        {{-- BACK TO DASHBOARD --}}
        <a href="{{ route('admin.index') }}"
            class="inline-block mb-5 text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
            ← Back to Dashboard
        </a>

        {{-- PAGE HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">

            {{-- PAGE TITLE --}}

            {{-- PAGE TITLE --}}
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">
                    All Orders
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    View and manage your customer orders.
                </p>
            </div>

            {{-- RIGHT-HAND CONTROLS --}}
            <div class="flex flex-col lg:items-end gap-4">


                <div class="flex flex-col lg:flex-row lg:items-center gap-3">

                    {{-- ORDER COUNT --}}
                    <span class="text-sm text-gray-500 whitespace-nowrap">
                        {{ $orders->total() }}
                        {{ \Illuminate\Support\Str::plural('order', $orders->total()) }}
                    </span>

                    {{-- STATUS FILTERS --}}
                    <div class="grid grid-cols-2 sm:flex gap-2">

                        @foreach ([
            '' => 'All Orders',
            'pending' => 'Pending',
            'dispatched' => 'Dispatched',
            'cancelled' => 'Cancelled',
        ] as $value => $label)
                            <a href="{{ route('admin.orders.index', $value !== '' ? ['status' => $value] : []) }}"
                                @if (($status ?? '') === $value) aria-current="page" @endif @class([
                                    'px-4 py-2.5 rounded-lg text-sm font-semibold text-center whitespace-nowrap transition-colors',
                                    'bg-pink-600 text-white' => ($status ?? '') === $value,
                                    'bg-gray-100 text-gray-600 hover:bg-pink-50 hover:text-pink-600' =>
                                        ($status ?? '') !== $value,
                                ])>
                                {{ $label }}
                            </a>
                        @endforeach

                    </div>

                </div>

            </div>

        </div>

        {{-- MOBILE ORDER CARDS --}}
        <div class="space-y-3 lg:hidden">

            @forelse ($orders as $order)
                <a href="{{ route('admin.orders.show', $order) }}"
                    class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:border-pink-300 hover:bg-pink-50/30 transition-colors">

                    {{-- ORDER NUMBER AND STATUS --}}
                    <div class="flex items-center justify-between gap-3 mb-3">

                        <span class="text-pink-600 font-semibold text-sm">
                            Order #{{ $order->id }}
                        </span>

                        <span @class([
                            'inline-block px-3 py-1 rounded-full text-xs font-medium',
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

                    {{-- CUSTOMER AND TOTAL --}}
                    <div class="flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <p class="font-semibold text-gray-900 break-words">
                                {{ $order->user?->name ?? 'Unknown customer' }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ $order->created_at->format('d M Y') }}
                            </p>

                        </div>

                        <p class="font-bold text-gray-900 whitespace-nowrap">
                            £{{ number_format($order->total_amount, 2) }}
                        </p>

                    </div>

                    {{-- VIEW ORDER --}}
                    <div class="flex justify-end mt-3 pt-3 border-t border-gray-100">

                        <span class="text-xs font-semibold text-pink-600">
                            View order →
                        </span>

                    </div>

                </a>

            @empty

                <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-500">
                    No orders found.
                </div>
            @endforelse

        </div>

        {{-- DESKTOP ORDERS TABLE --}}
        <div class="hidden lg:block bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <table class="w-full text-left text-sm">

                {{-- TABLE HEADINGS --}}
                <thead class="bg-gray-50 border-b border-gray-200">

                    <tr>
                        <th scope="col" class="px-5 py-4 font-semibold">Order</th>
                        <th scope="col" class="px-5 py-4 font-semibold">Customer</th>
                        <th scope="col" class="px-5 py-4 font-semibold">Date</th>
                        <th scope="col" class="px-5 py-4 font-semibold text-right">Total</th>
                        <th scope="col" class="px-5 py-4 font-semibold text-center">Status</th>
                        <th scope="col" class="px-5 py-4">
                            <span class="sr-only">View order</span>
                        </th>
                    </tr>

                </thead>

                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100">

                    @forelse ($orders as $order)
                        <tr class="group relative hover:bg-pink-50 transition-colors cursor-pointer">

                            {{-- ORDER NUMBER --}}
                            <td class="px-5 py-4 font-semibold">

                                <a href="{{ route('admin.orders.show', $order) }}"
                                    aria-label="View order #{{ $order->id }}"
                                    class="after:absolute after:inset-0 focus:outline-none focus-visible:after:ring-2 focus-visible:after:ring-inset focus-visible:after:ring-pink-500">

                                    <span class="text-pink-600 group-hover:underline">
                                        #{{ $order->id }}
                                    </span>

                                </a>

                            </td>

                            {{-- CUSTOMER --}}
                            <td class="px-5 py-4 text-gray-900 break-words">
                                {{ $order->user?->name ?? 'Unknown customer' }}
                            </td>

                            {{-- DATE --}}
                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ $order->created_at->format('d M Y') }}
                            </td>

                            {{-- TOTAL --}}
                            <td class="px-5 py-4 font-semibold text-right whitespace-nowrap">
                                £{{ number_format($order->total_amount, 2) }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">

                                <span @class([
                                    'inline-block px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap',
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

                            {{-- ROW INDICATOR --}}
                            <td class="px-5 py-4 text-right text-gray-400 group-hover:text-pink-600">
                                <span aria-hidden="true">›</span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($orders->hasPages())
            <div class="mt-6">
                {{ $orders->withQueryString()->links() }}
            </div>
        @endif

    </section>

@endsection
