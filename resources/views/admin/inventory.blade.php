@extends('layouts.admin')

@section('title', 'Inventory | Floofers Admin')

@section('content')

    <section class="mx-auto max-w-7xl px-4 sm:px-6 pt-28 pb-12 lg:pb-20">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-floofers-pink/30 bg-floofers-pink/10 px-5 py-4 text-floofers-dark">
                {{ session('success') }}
            </div>
        @endif

        {{-- BACK TO DASHBOARD --}}
        <a href="{{ route('admin.index') }}"
            class="inline-block mb-5 text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700">
            ← Back to Dashboard
        </a>

        {{-- PAGE HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">

            {{-- PAGE TITLE --}}
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">
                    Inventory Management
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Manage your products and stock levels.
                </p>
            </div>

            {{-- PRODUCT COUNT AND ADD BUTTON --}}
            <div class="flex items-center justify-between lg:justify-end gap-4">

                <span class="whitespace-nowrap text-sm text-gray-500">
                    {{ $products->count() }}
                    {{ \Illuminate\Support\Str::plural('product', $products->count()) }}
                </span>

                <a href="{{ route('admin.products.create') }}"
                    class="rounded-xl bg-pink-500 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-pink-600 whitespace-nowrap">
                    + Add Product
                </a>

            </div>

        </div>

        {{-- MOBILE PRODUCT CARDS --}}
        <div class="space-y-3 lg:hidden">

            @forelse ($products as $product)
                <a href="{{ route('admin.products.show', $product) }}"
                    class="block rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition-colors hover:border-pink-300 hover:bg-pink-50/30">

                    {{-- PRODUCT DETAILS AND STATUS --}}
                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">

                            <h2 class="font-semibold text-gray-900 break-words">
                                {{ $product->product_name }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $product->productType?->type_name ?? 'Uncategorised' }}
                            </p>

                        </div>

                        {{-- PRODUCT STATUS --}}
                        @if ($product->is_active)
                            <span
                                class="shrink-0 inline-flex rounded-full border border-pink-200 bg-pink-50 px-3 py-1 text-xs font-semibold text-pink-700">
                                Active
                            </span>
                        @else
                            <span
                                class="shrink-0 inline-flex rounded-full border border-gray-200 bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Archived
                            </span>
                        @endif

                    </div>

                    {{-- STOCK AND MANAGE --}}
                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-3">

                        <div class="flex items-center gap-2">

                            <span class="text-sm text-gray-500">
                                Total stock
                            </span>

                            <span class="font-bold text-gray-900">
                                {{ $product->variants->sum('stock_quantity') }}
                            </span>

                        </div>

                        <span class="text-sm font-semibold text-pink-600 whitespace-nowrap">
                            Manage →
                        </span>

                    </div>

                </a>

            @empty

                <div class="rounded-xl border border-gray-200 bg-white p-8 text-center text-gray-500">
                    No products found.
                </div>
            @endforelse

        </div>

        {{-- DESKTOP PRODUCT TABLE --}}
        <div class="hidden lg:block overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <table class="w-full text-left text-sm">

                {{-- TABLE HEADINGS --}}
                <thead class="border-b border-gray-200 bg-gray-50">

                    <tr class="text-gray-600">
                        <th scope="col" class="px-5 py-4 font-semibold">
                            Product
                        </th>

                        <th scope="col" class="px-5 py-4 font-semibold">
                            Category
                        </th>

                        <th scope="col" class="px-5 py-4 font-semibold text-center">
                            Total Stock
                        </th>

                        <th scope="col" class="px-5 py-4 font-semibold text-center">
                            Status
                        </th>

                        <th scope="col" class="px-5 py-4 font-semibold text-right">
                            Actions
                        </th>
                    </tr>

                </thead>

                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100">

                    @forelse ($products as $product)
                        <tr class="group relative transition-colors hover:bg-pink-50">

                            {{-- PRODUCT NAME --}}
                            <td class="px-5 py-4 font-semibold text-gray-900">
                                {{ $product->product_name }}
                            </td>

                            {{-- CATEGORY --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->productType?->type_name ?? 'Uncategorised' }}
                            </td>

                            {{-- TOTAL STOCK --}}
                            <td class="px-5 py-4 text-center font-semibold text-gray-900">
                                {{ $product->variants->sum('stock_quantity') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">

                                @if ($product->is_active)
                                    <span
                                        class="inline-flex rounded-full border border-pink-200 bg-pink-50 px-3 py-1 text-xs font-semibold text-pink-700">
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex rounded-full border border-gray-200 bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Archived
                                    </span>
                                @endif

                            </td>

                            {{-- MANAGE PRODUCT --}}
                            <td class="px-5 py-4 text-right">

                                <a href="{{ route('admin.products.show', $product) }}"
                                    class="text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700 whitespace-nowrap"
                                    aria-label="Manage {{ $product->product_name }}">
                                    Manage →
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
