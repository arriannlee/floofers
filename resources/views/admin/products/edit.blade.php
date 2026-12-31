@extends('layouts.admin')

@section('title', 'Edit Product | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">

        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-6 mb-8">

            {{-- PAGE TITLE --}}
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Edit Product
                </h1>

            </div>

            {{-- BACK TO PRODUCT MANAGEMENT --}}
            <a href="{{ route('admin.products.show', $product) }}"
                class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                ← Back to Product Management
            </a>

        </div>

        {{-- PRODUCT DETAILS --}}
        <div class="mb-10">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">

                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">

                    @csrf
                    @method('PATCH')

                    {{-- PRODUCT NAME AND CATEGORY --}}
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

                        {{-- PRODUCT NAME --}}
                        <div class="md:col-span-3">

                            <label for="product_name" class="block font-semibold mb-2">
                                Product Name *
                            </label>

                            <input type="text" id="product_name" name="product_name"
                                value="{{ old('product_name', $product->product_name) }}" required maxlength="255"
                                class="w-full rounded-xl border border-gray-300
                                bg-white px-4 py-3
                                focus:border-pink-500 focus:ring-2
                                focus:ring-pink-100 focus:outline-none
                                transition-colors">

                            @error('product_name')
                                <p class="text-red-600 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- PRODUCT CATEGORY --}}
                        <div class="md:col-span-2">

                            <label for="product_type_id" class="block font-semibold mb-2">
                                Product Category *
                            </label>

                            <div class="relative">

                                <select id="product_type_id" name="product_type_id" required
                                    class="w-full appearance-none rounded-xl
                                    border border-gray-300 bg-white
                                    px-4 py-3 pr-12 text-gray-900
                                    focus:border-pink-500 focus:ring-2
                                    focus:ring-pink-100 focus:outline-none
                                    transition-colors cursor-pointer">

                                    @foreach ($productTypes as $productType)
                                        <option value="{{ $productType->id }}" @selected(old('product_type_id', $product->product_type_id) == $productType->id)>
                                            {{ $productType->type_name }}
                                        </option>
                                    @endforeach

                                </select>

                                {{-- CUSTOM DROPDOWN CHEVRON --}}
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4 text-gray-500
                                    absolute right-4 top-1/2
                                    -translate-y-1/2 pointer-events-none"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                    aria-hidden="true">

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

                    {{-- PRODUCT DESCRIPTION --}}
                    <div>

                        <label for="product_description" class="block font-semibold mb-2">
                            Product Description *
                        </label>

                        <textarea id="product_description" name="product_description" rows="5" required
                            class="w-full rounded-xl border border-gray-300
                            bg-white px-4 py-3
                            focus:border-pink-500 focus:ring-2
                            focus:ring-pink-100 focus:outline-none
                            transition-colors">{{ old('product_description', $product->product_description) }}</textarea>

                        @error('product_description')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- PRODUCT IMAGE --}}
                    <div>

                        <label for="product_image" class="block font-semibold mb-2">
                            Replace Product Image
                        </label>

                        <input type="file" id="product_image" name="product_image"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full rounded-xl border
                            border-gray-300 bg-white px-4 py-3
                            text-sm text-gray-700
                            file:mr-4 file:rounded-lg file:border-0
                            file:bg-pink-50 file:px-4 file:py-2
                            file:font-semibold file:text-pink-600
                            hover:file:bg-pink-100
                            file:cursor-pointer">

                        <p class="text-sm text-gray-500 mt-2">
                            Leave empty to keep the existing image.
                        </p>

                        @error('product_image')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- FORM ACTIONS --}}
                    <div
                        class="flex flex-wrap items-center justify-end
                    gap-3 pt-6 border-t border-gray-100">

                        {{-- CANCEL --}}
                        <a href="{{ route('admin.products.show', $product) }}"
                            class="bg-gray-100 hover:bg-gray-200
                            text-gray-700 px-6 py-3 rounded-xl
                            text-sm font-semibold transition-colors">
                            Cancel
                        </a>

                        {{-- SAVE CHANGES --}}
                        <button type="submit"
                            class="bg-pink-500 hover:bg-pink-600
                            text-white px-6 py-3 rounded-xl
                            text-sm font-semibold transition-colors
                            cursor-pointer">
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

@endsection
