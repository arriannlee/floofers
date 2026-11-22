@extends('layouts.admin')

@section('title', 'Product Management | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-floofers-pink/30 bg-floofers-pink/10 px-5 py-4 text-floofers-dark">
                {{ session('success') }}
            </div>
        @endif


        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-6 mb-8">

            {{-- PAGE TITLE --}}
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Product Management
                </h1>

            </div>

            {{-- RIGHT-HAND CONTROLS --}}
            <div class="flex flex-col items-end gap-5">

                {{-- BACK TO INVENTORY --}}
                <a href="{{ route('admin.inventory') }}"
                    class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                    ← Back to Inventory
                </a>

                {{-- PRODUCT ACTIONS --}}
                <div class="flex flex-wrap items-center justify-end gap-3">

                    {{-- EDIT PRODUCT --}}
                    <a href="{{ route('admin.products.edit', $product) }}"
                        class="bg-pink-500 hover:bg-pink-600 text-white
                        px-5 py-3 rounded-xl font-semibold transition-colors">
                        Edit Product
                    </a>

                    {{-- ARCHIVE / RESTORE PRODUCT --}}
                    <div x-data="{ showModal: false }">

                        <button type="button" @click="showModal = true"
                            class="{{ $product->is_active
                                ? 'bg-red-50 text-red-600 hover:bg-red-100'
                                : 'bg-green-50 text-green-700 hover:bg-green-100' }}
                            px-5 py-3 rounded-xl font-semibold
                            transition-colors cursor-pointer">

                            {{ $product->is_active ? 'Archive Product' : 'Restore Product' }}

                        </button>

                        {{-- CONFIRMATION MODAL --}}
                        <template x-teleport="body">

                            <div x-show="showModal" x-cloak @keydown.escape.window="showModal = false"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">

                                <div @click.outside="showModal = false" role="dialog" aria-modal="true"
                                    aria-labelledby="product-status-modal-title"
                                    class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">

                                    {{-- ICON --}}
                                    <div
                                        class="w-12 h-12 rounded-full mb-5 flex items-center justify-center
                                    {{ $product->is_active ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">

                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">

                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 001.73 3h16.9a2 2 0 001.73-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                        </svg>

                                    </div>

                                    {{-- TITLE --}}
                                    <h2 id="product-status-modal-title" class="text-2xl font-bold text-gray-900 mb-3">

                                        {{ $product->is_active ? 'Archive Product?' : 'Restore Product?' }}

                                    </h2>

                                    {{-- DESCRIPTION --}}
                                    <p class="text-gray-600 leading-relaxed mb-8">

                                        @if ($product->is_active)
                                            Are you sure you want to archive
                                            <strong>{{ $product->product_name }}</strong>?

                                            This will hide the product and all its variants
                                            from the shop. You can restore it later.
                                        @else
                                            Are you sure you want to restore
                                            <strong>{{ $product->product_name }}</strong>?

                                            This will make the product available in the shop
                                            again, subject to each variant's status.
                                        @endif

                                    </p>

                                    {{-- ACTIONS --}}
                                    <div class="flex justify-end gap-3">

                                        <button type="button" @click="showModal = false"
                                            class="px-5 py-2.5 rounded-xl bg-gray-100
                                            text-gray-700 font-semibold hover:bg-gray-200
                                            transition-colors cursor-pointer">
                                            Cancel
                                        </button>

                                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="{{ $product->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}
                                                px-5 py-2.5 rounded-xl text-white
                                                font-semibold transition-colors cursor-pointer">

                                                {{ $product->is_active ? 'Archive Product' : 'Restore Product' }}

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </template>

                    </div>

                </div>

            </div>

        </div>

        {{-- PRODUCT OVERVIEW --}}
        <div class="mb-10">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

                    {{-- PRODUCT NAME --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                            Product Name
                        </p>

                        <p class="text-lg font-semibold text-gray-900">
                            {{ $product->product_name }}
                        </p>
                    </div>

                    {{-- CATEGORY --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                            Category
                        </p>

                        <p class="text-lg font-semibold text-gray-900">
                            {{ $product->productType?->type_name ?? 'Uncategorised' }}
                        </p>
                    </div>

                    {{-- INVENTORY SUMMARY --}}
                    <div class="flex md:justify-end gap-10">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                                Variants
                            </p>

                            <p class="text-lg font-semibold text-gray-900">
                                {{ $product->variants->count() }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                                Stock
                            </p>

                            <p class="text-lg font-semibold text-gray-900">
                                {{ number_format($product->variants->sum('stock_quantity')) }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- PRODUCT DESCRIPTION --}}
                <div class="border-t border-gray-100 pt-6">

                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">
                        Description
                    </p>

                    <p class="text-gray-600 leading-relaxed">
                        {{ $product->product_description ?: 'No description added.' }}
                    </p>

                </div>

            </div>

        </div>

        {{-- PRODUCT VARIANTS --}}
        <div>

            <div class="flex items-center justify-between gap-4 mb-5">

                <h2 class="text-2xl font-bold text-gray-900">
                    Product Variants
                </h2>

                <a href="{{ route('admin.variants.create', $product) }}"
                    class="bg-pink-500 hover:bg-pink-600 text-white
                    px-5 py-3 rounded-xl font-semibold transition-colors">
                    + Add Variant
                </a>

            </div>

            {{-- VARIANTS TABLE --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">

                <table class="w-full min-w-[700px] text-left">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr class="text-sm text-gray-600">
                            <th class="w-[32%] px-6 py-4">Colour</th>
                            <th class="w-[24%] px-6 py-4">SKU</th>
                            <th class="w-[16%] px-6 py-4">Price</th>
                            <th class="w-[16%] px-6 py-4">Stock</th>
                            <th class="w-[12%] px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($product->variants as $variant)
                            <tr class="hover:bg-pink-50 transition-colors">

                                {{-- COLOUR --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        @if ($variant->colour)
                                            <span class="w-5 h-5 shrink-0 rounded-full border border-gray-200"
                                                style="background-color: {{ $variant->colour->colour }}">
                                            </span>

                                            {{ $variant->colour->colour_name }}
                                        @else
                                            <span class="text-gray-500">
                                                Standard
                                            </span>
                                        @endif

                                    </div>

                                </td>

                                {{-- SKU --}}
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $variant->sku }}
                                </td>

                                {{-- PRICE --}}
                                <td class="px-6 py-4 font-semibold">
                                    £{{ number_format($variant->price, 2) }}
                                </td>

                                {{-- STOCK --}}
                                <td class="px-6 py-4 font-semibold">
                                    {{ $variant->stock_quantity }}
                                </td>

                                {{-- ACTIONS --}}
                                <td class="px-6 py-4 text-right">

                                    <div class="flex items-center justify-end gap-4">

                                        {{-- EDIT VARIANT --}}
                                        <a href="{{ route('admin.variants.edit', $variant) }}"
                                            class="text-pink-600 hover:text-pink-700
                                            font-semibold text-sm transition-colors">
                                            Edit
                                        </a>

                                        {{-- ARCHIVE / RESTORE VARIANT --}}
                                        <form action="{{ route('admin.variants.toggle-status', $variant) }}" method="POST"
                                            onsubmit="return confirm('{{ $variant->is_active ? 'Archive this variant?' : 'Restore this variant?' }}')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="{{ $variant->is_active ? 'text-red-600 hover:text-red-700' : 'text-green-600 hover:text-green-700' }}
                                                font-semibold text-sm transition-colors cursor-pointer">

                                                {{ $variant->is_active ? 'Archive' : 'Restore' }}

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No variants configured for this product.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
