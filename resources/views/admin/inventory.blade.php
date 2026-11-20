@extends('layouts.app')

@section('title', 'Inventory | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-40 pb-12">

        <a href="{{ route('admin.index') }}" class="text-gray-600 hover:text-pink-500 transition-colors">
            ← Back to Dashboard
        </a>

        <h1 class="font-['Kalam'] text-4xl font-bold mt-8 mb-4">
            Inventory Management 🐾
        </h1>

        <p class="text-gray-600 mb-8">
            Manage your product variants and stock quantities.
        </p>

        <!-- PRODUCT MANAGEMENT -->
        <div class="mb-10">

            <div class="flex items-center justify-between mb-5">
                <h2 class="font-['Kalam'] text-2xl font-bold">
                    Product Management
                </h2>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500">
                        {{ $products->count() }} products
                    </span>

                    <a href="{{ route('admin.products.create') }}"
                        class="bg-pink-500 hover:bg-pink-600 text-white
              px-5 py-3 rounded-xl text-sm font-semibold
              transition-colors">
                        + Add Product
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr class="text-sm text-gray-600">
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($products as $product)
                            <tr class="hover:bg-pink-50 transition-colors">

                                <td class="px-6 py-4 font-semibold">
                                    {{ $product->product_name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->productType?->type_name ?? 'Uncategorised' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-400">
                                        Actions coming next
                                    </span>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                    No products found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <h2 class="font-['Kalam'] text-2xl font-bold mb-5">
            Stock Management
        </h2>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">

            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-5 py-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-5 py-4 text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif


            <table class="w-full text-left">

                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-sm text-gray-600">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Colour</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Update</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach ($variants as $variant)
                        <tr class="hover:bg-pink-50 transition-colors">

                            <td class="px-6 py-4 font-semibold">
                                {{ $variant->product->product_name }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <span class="w-5 h-5 rounded-full border border-gray-200"
                                        style="background-color: {{ $variant->colour->colour }}">
                                    </span>

                                    {{ $variant->colour->colour_name }}

                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $variant->sku }}
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ $variant->stock_quantity }}
                            </td>

                            <td class="px-6 py-4">

                                @if ($variant->stock_quantity === 0)
                                    <span class="text-red-600 font-semibold text-sm">
                                        Out of Stock
                                    </span>
                                @elseif ($variant->stock_quantity < 5)
                                    <span class="text-orange-600 font-semibold text-sm">
                                        Low Stock
                                    </span>
                                @else
                                    <span class="text-green-600 font-semibold text-sm">
                                        In Stock
                                    </span>
                                @endif

                            </td>


                            <td class="px-6 py-4">

                                <form action="{{ route('admin.inventory.update', $variant) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number" name="stock_quantity" min="0" max="99999" step="1"
                                        required value="{{ $variant->stock_quantity }}"
                                        class="w-20 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none">

                                    <button type="submit"
                                        class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors cursor-pointer">
                                        Save
                                    </button>

                                </form>

                            </td>


                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>


    </section>

@endsection
