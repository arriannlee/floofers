@extends('layouts.app')

@section('title', 'Add Product | Floofers Admin')

@section('content')

    <section class="max-w-4xl mx-auto px-6 pt-40 pb-12">

        <a href="{{ route('admin.inventory') }}" class="text-gray-600 hover:text-pink-500 transition-colors">
            ← Back to Inventory
        </a>

        <h1 class="font-['Kalam'] text-4xl font-bold mt-8 mb-4">
            Add Product 🐾
        </h1>

        <p class="text-gray-600 mb-8">
            Create a new product for your Floofers catalogue.
        </p>


        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                x-data="{ category: @js(old('product_type_id', '')) }">
                @csrf

                <!-- PRODUCT NAME -->
                <div>
                    <label for="product_name" class="block font-semibold mb-2">
                        Product Name *
                    </label>

                    <input type="text" id="product_name" name="product_name" value="{{ old('product_name') }}" required
                        maxlength="255" placeholder="e.g. Floofers Sparkle Spray"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3
                       focus:border-pink-500 focus:outline-none">

                    @error('product_name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PRODUCT CATEGORY -->
                <div>
                    <label for="product_type_id" class="block font-semibold mb-2">
                        Product Category *
                    </label>

                    <select id="product_type_id" name="product_type_id" x-model="category" required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3
                       focus:border-pink-500 focus:outline-none">
                        <option value="">Select a category</option>

                        @foreach ($productTypes as $productType)
                            <option value="{{ $productType->id }}">
                                {{ $productType->type_name }}
                            </option>
                        @endforeach

                        <option value="new">+ Add New Category</option>
                    </select>

                    @error('product_type_id')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NEW CATEGORY NAME -->
                <div x-show="category === 'new'" x-cloak>
                    <label for="new_category" class="block font-semibold mb-2">
                        New Category Name *
                    </label>

                    <input type="text" id="new_category" name="new_category" value="{{ old('new_category') }}"
                        :required="category === 'new'" :disabled="category !== 'new'" maxlength="255"
                        placeholder="e.g. Sparkle Spray"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3
                       focus:border-pink-500 focus:outline-none">

                    @error('new_category')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                <!-- NEW CATEGORY MEASUREMENTS -->
                <div x-show="category === 'new'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="amount" class="block font-semibold mb-2">
                            Amount *
                        </label>

                        <input type="number" id="amount" name="amount" min="1" step="1"
                            value="{{ old('amount') }}" :required="category === 'new'"
                            :disabled="category !== 'new'" placeholder="e.g. 250"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                   focus:border-pink-500 focus:outline-none">

                        @error('amount')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="unit" class="block font-semibold mb-2">
                            Unit *
                        </label>

                        <select id="unit" name="unit" :required="category === 'new'"
                            :disabled="category !== 'new'"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3
                   focus:border-pink-500 focus:outline-none">
                            <option value="">Select a unit</option>
                            <option value="ml" @selected(old('unit') === 'ml')>ml</option>
                            <option value="g" @selected(old('unit') === 'g')>g</option>
                            <option value="l" @selected(old('unit') === 'l')>Litres</option>
                            <option value="kg" @selected(old('unit') === 'kg')>kg</option>
                            <option value="items" @selected(old('unit') === 'items')>Items</option>
                        </select>

                        @error('unit')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- PRODUCT DESCRIPTION -->
                <div>
                    <label for="product_description" class="block font-semibold mb-2">
                        Product Description
                    </label>

                    <textarea id="product_description" name="product_description" rows="5" placeholder="Describe your product..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3
                       focus:border-pink-500 focus:outline-none">{{ old('product_description') }}</textarea>

                    @error('product_description')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PRODUCT IMAGE -->
                <div>
                    <label for="product_image" class="block font-semibold mb-2">
                        Product Image
                    </label>

                    <input type="file" id="product_image" name="product_image" accept="image/jpeg,image/png,image/webp"
                        class="block w-full rounded-xl border border-gray-300
                       px-4 py-3 text-sm
                       file:mr-4 file:rounded-lg file:border-0
                       file:bg-pink-50 file:px-4 file:py-2
                       file:font-semibold file:text-pink-600
                       hover:file:bg-pink-100">

                    <p class="text-sm text-gray-500 mt-2">
                        JPG, PNG or WebP.
                    </p>

                    @error('product_image')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- FORM ACTIONS -->
                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">

                    <a href="{{ route('admin.inventory') }}"
                        class="px-6 py-3 rounded-xl border border-gray-300
                       text-gray-700 font-semibold hover:bg-gray-50
                       transition-colors">
                        Cancel
                    </a>

                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white
                       px-6 py-3 rounded-xl font-semibold
                       transition-colors cursor-pointer">
                        Save Product
                    </button>

                </div>

            </form>

        </div>


    </section>

@endsection
