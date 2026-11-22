@extends('layouts.admin')

@section('title', 'Inventory | Floofers Admin')

@section('content')
    <section class="mx-auto max-w-7xl px-6 pt-10 pb-20">
        {{-- PRODUCT MANAGEMENT --}}
        <div class="mb-10">
            {{-- PAGE HEADER --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-6">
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
                       class="text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700">
                        ← Back to Dashboard
                    </a>

                    {{-- PRODUCT COUNT AND ADD BUTTON --}}
                    <div class="flex flex-wrap items-center justify-end gap-4">
                        <span class="whitespace-nowrap text-sm text-gray-500">
                            {{ $products->count() }}
                            {{ \Illuminate\Support\Str::plural('product', $products->count()) }}
                        </span>

                        <a href="{{ route('admin.products.create') }}"
                           class="rounded-xl bg-pink-500 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-pink-600">
                            + Add Product
                        </a>
                    </div>
                </div>
            </div>

            {{-- PRODUCT TABLE --}}
            <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
                <table class="w-full text-left">
                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr class="text-sm text-gray-600">
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Total Stock</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr class="transition-colors hover:bg-pink-50">
                                <td class="px-6 py-4 font-semibold">
                                    {{ $product->product_name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->productType?->type_name ?? 'Uncategorised' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->variants->sum('stock_quantity') }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($product->is_active)
                                        <span class="inline-flex rounded-full border border-pink-200 bg-pink-50 px-3 py-1 text-xs font-semibold text-pink-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full border border-gray-200 bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Archived
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.products.show', $product) }}"
                                       class="text-sm font-semibold text-pink-600 transition-colors hover:text-pink-700">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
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
