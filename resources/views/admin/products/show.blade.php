@extends('layouts.admin')

@section('title', 'Product Management | Floofers Admin')

@section('content')

    <section class="mx-auto max-w-7xl px-4 pt-24 pb-20 sm:px-6 lg:pt-28">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-floofers-pink/30 bg-floofers-pink/10 px-5 py-4 text-floofers-dark">
                {{ session('success') }}
            </div>
        @endif

        {{-- BACK TO INVENTORY --}}
        <a href="{{ route('admin.inventory') }}"
            class="mb-5 inline-block text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700">
            ← Back to Inventory
        </a>

        {{-- PAGE HEADER --}}
        <div class="mb-6 flex flex-col gap-5 lg:mb-8 lg:flex-row lg:items-center lg:justify-between">

            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                Product Management
            </h1>

            {{-- PRODUCT ACTIONS --}}
            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('admin.products.edit', $product) }}"
                    class="rounded-xl bg-pink-500 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-pink-600 sm:px-5">
                    Edit Product
                </a>

                <x-confirm-status-modal :action="route('admin.products.toggle-status', $product)" :is-active="$product->is_active" item-type="Product" :item-name="$product->product_name"
                    :description="$product->is_active
                        ? 'This will hide the product and all its variants from the shop. You can restore it later.'
                        : 'This will make the product available in the shop again, subject to each variant\'s status.'" />

                @unless ($product->is_active)
                    <x-confirm-delete-modal :action="route('admin.products.destroy', $product)" item-type="Product" :item-name="$product->product_name"
                        description="This will remove the product from the shop and admin listings. Order history and stock records are kept." />
                @endunless

            </div>

        </div>

        {{-- PRODUCT OVERVIEW --}}
        <div class="mb-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 lg:mb-10 lg:p-8">

            <div class="grid grid-cols-2 gap-x-4 gap-y-5 lg:grid-cols-[2fr_2fr_1fr_1fr] lg:gap-8">

                {{-- PRODUCT NAME --}}
                <div class="col-span-2 lg:col-span-1">

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Product Name
                    </p>

                    <p class="font-semibold text-gray-900 sm:text-lg">
                        {{ $product->product_name }}
                    </p>

                </div>

                {{-- CATEGORY --}}
                <div class="col-span-2 lg:col-span-1">

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Category
                    </p>

                    <p class="font-semibold text-gray-900 sm:text-lg">
                        {{ $product->productType?->type_name ?? 'Uncategorised' }}
                    </p>

                </div>

                {{-- VARIANT COUNT --}}
                <div>

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Variants
                    </p>

                    <p class="text-xl font-bold text-gray-900">
                        {{ $product->variants->count() }}
                    </p>

                </div>

                {{-- TOTAL STOCK --}}
                <div>

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Stock
                    </p>

                    <p class="text-xl font-bold text-gray-900">
                        {{ number_format($product->variants->sum('stock_quantity')) }}
                    </p>

                </div>

            </div>

            {{-- PRODUCT DESCRIPTION --}}
            <div class="mt-5 border-t border-gray-100 pt-5 lg:mt-8 lg:pt-6">

                <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Description
                </p>

                <p class="text-sm leading-relaxed text-gray-600 sm:text-base">
                    {{ $product->product_description ?: 'No description added.' }}
                </p>

            </div>

        </div>

        {{-- PRODUCT VARIANTS --}}
        <div>

            {{-- VARIANTS HEADER --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                    Product Variants
                </h2>

                <a href="{{ route('admin.variants.create', $product) }}"
                    class="whitespace-nowrap rounded-xl bg-pink-500 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-pink-600 sm:px-5">
                    + Add Variant
                </a>

            </div>

            {{-- RESPONSIVE VARIANTS LIST --}}
            <div class="space-y-3 lg:space-y-0 lg:rounded-2xl lg:border lg:border-gray-200 lg:bg-white lg:shadow-sm">

                {{-- DESKTOP COLUMN HEADINGS --}}
                <div
                    class="hidden grid-cols-[2fr_1.5fr_1fr_0.75fr_1.5fr] items-center gap-4 rounded-t-2xl border-b border-gray-200 bg-gray-50 px-6 py-4 text-sm font-semibold text-gray-600 lg:grid">

                    <span>Colour</span>
                    <span>SKU</span>
                    <span>Price</span>
                    <span>Stock</span>
                    <span class="text-right">Actions</span>

                </div>

                @forelse ($product->variants as $variant)
                    <div
                        class="grid grid-cols-2 items-center gap-x-4 gap-y-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition-colors lg:grid-cols-[2fr_1.5fr_1fr_0.75fr_1.5fr] lg:gap-4 lg:rounded-none lg:border-0 lg:border-b lg:border-gray-100 lg:px-6 lg:py-4 lg:shadow-none lg:last:rounded-b-2xl lg:last:border-b-0 lg:hover:bg-pink-50">

                        {{-- COLOUR --}}
                        <div class="col-span-2 min-w-0 lg:col-span-1">

                            <div class="flex items-center gap-3">

                                @if ($variant->colour)
                                    <span class="h-5 w-5 shrink-0 rounded-full border border-gray-200"
                                        style="background-color: {{ $variant->colour->colour }}">
                                    </span>
                                @endif

                                <div class="min-w-0">

                                    <p class="font-semibold text-gray-900">
                                        {{ $variant->colour?->colour_name ?? 'Standard' }}
                                    </p>

                                    {{-- MOBILE SKU --}}
                                    <p class="mt-1 break-all text-xs text-gray-500 lg:hidden">
                                        {{ $variant->sku }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- DESKTOP SKU --}}
                        <div class="hidden break-all text-sm text-gray-500 lg:block">
                            {{ $variant->sku }}
                        </div>

                        {{-- PRICE --}}
                        <div>

                            <p class="mb-1 text-xs font-medium text-gray-500 lg:hidden">
                                Price
                            </p>

                            <p class="font-semibold text-gray-900">
                                £{{ number_format($variant->price, 2) }}
                            </p>

                        </div>

                        {{-- STOCK --}}
                        <div class="text-right lg:text-left">

                            <p class="mb-1 text-xs font-medium text-gray-500 lg:hidden">
                                Stock
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $variant->stock_quantity }}
                            </p>

                        </div>

                        {{-- ACTIONS --}}
                        <div
                            class="col-span-2 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-3 lg:col-span-1 lg:justify-end lg:border-0 lg:pt-0">

                            {{-- EDIT VARIANT --}}
                            <a href="{{ route('admin.variants.edit', $variant) }}"
                                class="text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700">

                                <span class="lg:hidden">Edit Variant</span>
                                <span class="hidden lg:inline">Edit</span>

                            </a>

                            {{-- ARCHIVE / RESTORE VARIANT --}}
                            <x-confirm-status-modal :action="route('admin.variants.toggle-status', $variant)" :is-active="$variant->is_active" item-type="Variant"
                                :item-name="$product->product_name .
                                    ' - ' .
                                    ($variant->colour?->colour_name ?? 'Standard') .
                                    ' (' .
                                    $variant->sku .
                                    ')'" :description="$variant->is_active
                                    ? 'This will hide this variant from the shop. You can restore it later.'
                                    : 'This will make this variant available again, provided its parent product is active.'" :compact="true" />

                            {{-- DELETE ARCHIVED VARIANT --}}
                            @unless ($variant->is_active)
                                <x-confirm-delete-modal :action="route('admin.variants.destroy', $variant)" item-type="Variant"
                                    :item-name="$product->product_name .
                                        ' - ' .
                                        ($variant->colour?->colour_name ?? 'Standard') .
                                        ' (' .
                                        $variant->sku .
                                        ')'"
                                    description="This will remove this variant from the shop and admin listings. Order history and stock records are kept."
                                    :compact="true" />
                            @endunless

                        </div>

                    </div>

                @empty

                    <div
                        class="rounded-xl border border-gray-200 bg-white px-6 py-10 text-center text-sm text-gray-500 lg:border-0">
                        No variants configured for this product.
                    </div>
                @endforelse

            </div>

        </div>

    </section>

@endsection
