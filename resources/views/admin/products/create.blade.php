@extends('layouts.admin')

@section('title', 'Add Product | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">

        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-center justify-between gap-6 mb-4">

            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Add Product
            </h1>

            <a href="{{ route('admin.inventory') }}"
                class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                ← Back to Inventory Management
            </a>

        </div>

        {{-- ADD PRODUCT FORM --}}
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 space-y-6" x-data="{ category: @js(old('product_type_id', '')) }">

            @csrf

            {{-- PRODUCT NAME AND CATEGORY --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- PRODUCT NAME --}}
                <div>
                    <label for="product_name" class="block font-semibold mb-2">
                        Product Name *
                    </label>

                    <input type="text" id="product_name" name="product_name" value="{{ old('product_name') }}" required
                        maxlength="255" placeholder="e.g. Floofers Sparkle Spray"
                        class="w-full rounded-xl border border-gray-300
                        px-4 py-3 focus:border-pink-500
                        focus:ring-2 focus:ring-pink-100
                        focus:outline-none transition-colors">

                    @error('product_name')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- PRODUCT CATEGORY --}}
                <div>
                    <label for="product_type_id" class="block font-semibold mb-2">
                        Product Category *
                    </label>

                    <div class="relative">

                        <select id="product_type_id" name="product_type_id" x-model="category" required
                            class="w-full appearance-none rounded-xl
                            border border-gray-300 bg-white
                            px-4 py-3 pr-12
                            focus:border-pink-500
                            focus:ring-2 focus:ring-pink-100
                            focus:outline-none transition-colors
                            cursor-pointer">

                            <option value="">Select a category</option>

                            @foreach ($productTypes as $productType)
                                <option value="{{ $productType->id }}">
                                    {{ $productType->type_name }}
                                </option>
                            @endforeach

                            <option value="new">
                                + Add New Category
                            </option>

                        </select>

                        {{-- CUSTOM DROPDOWN ARROW --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 text-gray-500 absolute
                            right-4 top-1/2 -translate-y-1/2
                            pointer-events-none"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>

                    </div>

                    @error('product_type_id')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- NEW CATEGORY DETAILS --}}
            <div x-show="category === 'new'" x-cloak
                class="rounded-xl border border-pink-100
                bg-pink-50/40 p-6 space-y-5">

                <h2 class="text-base font-bold text-gray-900">
                    New Category Details
                </h2>

                {{-- CATEGORY NAME --}}
                <div>
                    <label for="new_category" class="block font-semibold mb-2">
                        Category Name *
                    </label>

                    <input type="text" id="new_category" name="new_category" value="{{ old('new_category') }}"
                        :required="category === 'new'" :disabled="category !== 'new'" maxlength="255"
                        placeholder="e.g. Sparkle Spray"
                        class="w-full rounded-xl border border-gray-300
                        bg-white px-4 py-3
                        focus:border-pink-500
                        focus:ring-2 focus:ring-pink-100
                        focus:outline-none">

                    @error('new_category')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- AMOUNT AND UNIT --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <div>
                        <label for="amount" class="block font-semibold mb-2">
                            Amount *
                        </label>

                        <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="1"
                            step="1" :required="category === 'new'" :disabled="category !== 'new'"
                            placeholder="e.g. 250"
                            class="w-full rounded-xl border
                            border-gray-300 bg-white px-4 py-3
                            focus:border-pink-500
                            focus:ring-2 focus:ring-pink-100
                            focus:outline-none">

                        @error('amount')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="unit" class="block font-semibold mb-2">
                            Unit *
                        </label>

                        <div class="relative">

                            <select id="unit" name="unit" :required="category === 'new'"
                                :disabled="category !== 'new'"
                                class="w-full appearance-none rounded-xl
                                border border-gray-300 bg-white
                                px-4 py-3 pr-12
                                focus:border-pink-500
                                focus:ring-2 focus:ring-pink-100
                                focus:outline-none cursor-pointer">

                                <option value="">Select a unit</option>
                                <option value="ml" @selected(old('unit') === 'ml')>ml</option>
                                <option value="g" @selected(old('unit') === 'g')>g</option>
                                <option value="l" @selected(old('unit') === 'l')>Litres</option>
                                <option value="kg" @selected(old('unit') === 'kg')>kg</option>
                                <option value="items" @selected(old('unit') === 'items')>Items</option>

                            </select>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 text-gray-500 absolute
                                right-4 top-1/2 -translate-y-1/2
                                pointer-events-none"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>

                        </div>

                        @error('unit')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

            </div>

            {{-- PRODUCT DESCRIPTION --}}
            <div>
                <label for="product_description" class="block font-semibold mb-2">
                    Product Description *
                </label>

                <textarea id="product_description" name="product_description" rows="5" required placeholder="Describe your product..."
                    class="w-full rounded-xl border border-gray-300
                    px-4 py-3 focus:border-pink-500
                    focus:ring-2 focus:ring-pink-100
                    focus:outline-none transition-colors">{{ old('product_description') }}</textarea>

                @error('product_description')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- PRODUCT IMAGE --}}
            <div>
                <label for="product_image" class="block font-semibold mb-2">
                    Product Image
                </label>

                <input type="file" id="product_image" name="product_image" accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-xl border
                    border-gray-300 bg-white px-4 py-3
                    text-sm text-gray-700
                    file:mr-4 file:rounded-lg file:border-0
                    file:bg-pink-50 file:px-4 file:py-2
                    file:font-semibold file:text-pink-600
                    hover:file:bg-pink-100
                    file:cursor-pointer">

                <p class="text-sm text-gray-500 mt-2">
                    JPG, PNG or WebP.
                </p>

                @error('product_image')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- FORM ACTIONS --}}
            <div class="flex flex-wrap items-center justify-end
            gap-3 pt-6 border-t border-gray-100">

                <a href="{{ route('admin.inventory') }}"
                    class="bg-gray-100 hover:bg-gray-200
                    text-gray-700 px-6 py-3 rounded-xl
                    text-sm font-semibold transition-colors">
                    Cancel
                </a>

                <button type="submit"
                    class="bg-pink-500 hover:bg-pink-600
                    text-white px-6 py-3 rounded-xl
                    text-sm font-semibold transition-colors
                    cursor-pointer">
                    Add Product
                </button>

            </div>

        </form>

    </section>

@endsection
