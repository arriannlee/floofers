@extends('layouts.admin')
@section('title', 'Inventory | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">

        {{-- PRODUCT MANAGEMENT --}}
        <div class="mb-10">

            {{-- PAGE HEADER --}}
            <div class="flex flex-wrap items-end justify-between gap-6 mb-5">

                {{-- PAGE TITLE --}}
                <div>
                    <h2 class="text-3xl font-bold">
                        Inventory Management
                    </h2>
                </div>

                {{-- RIGHT-HAND CONTROLS --}}
                <div class="flex flex-col items-end gap-5">

                    {{-- BACK TO DASHBOARD --}}
                    <a href="{{ route('admin.index') }}"
                        class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                        ← Back to Dashboard
                    </a>

                    {{-- PRODUCT COUNT AND ADD BUTTON --}}
                    <div class="flex flex-wrap items-center justify-end gap-4">

                        <span class="text-sm text-gray-500 whitespace-nowrap">
                            {{ $products->count() }}
                            {{ \Illuminate\Support\Str::plural('product', $products->count()) }}
                        </span>

                        <a href="{{ route('admin.products.create') }}"
                            class="bg-pink-500 hover:bg-pink-600 text-white
                            px-5 py-3 rounded-xl text-sm font-semibold
                            transition-colors">
                            + Add Product
                        </a>

                    </div>

                </div>

            </div>

            {{-- KEEP YOUR EXISTING PRODUCT TABLE BELOW --}}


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
                                    <a href="{{ route('admin.products.show', $product) }}"
                                        class="text-pink-600 hover:text-pink-700 font-semibold text-sm transition-colors">
                                        Manage
                                    </a>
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




    </section>

@endsection
