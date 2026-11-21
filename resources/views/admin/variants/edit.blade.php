@extends('layouts.admin')

@section('title', 'Edit Variant | Floofers Admin')

@section('content')

    <section class="max-w-7xl mx-auto px-6 pt-10 pb-20">

        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-center justify-between gap-6 mb-4">

            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Edit Variant
            </h1>

            <a href="{{ route('admin.products.show', $variant->product) }}"
                class="text-pink-600 hover:text-pink-700 text-sm font-semibold transition-colors">
                ← Back to Product Management
            </a>

        </div>

        {{-- EDIT VARIANT FORM --}}
        <form action="{{ route('admin.variants.update', $variant) }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 space-y-8" x-data="{
                colourMode: @js(old('colour_mode', $variant->colour_id ? 'existing' : 'standard'))
            }">

            @csrf
            @method('PATCH')

            {{-- COLOUR OPTIONS --}}
            <div>

                <label class="block font-semibold mb-3">
                    Colour Option
                </label>

                {{-- SEGMENTED SELECTOR --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                    <label class="cursor-pointer">
                        <input type="radio" name="colour_mode" value="existing" x-model="colourMode" class="sr-only peer">

                        <span
                            class="flex items-center justify-center
                        px-4 py-3 rounded-xl border border-gray-200
                        bg-gray-50 text-gray-600 text-sm font-semibold
                        transition-colors
                        peer-checked:bg-pink-50
                        peer-checked:border-pink-500
                        peer-checked:text-pink-700
                        peer-focus-visible:ring-2
                        peer-focus-visible:ring-pink-500
                        hover:border-pink-300">
                            Existing Colour
                        </span>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="colour_mode" value="new" x-model="colourMode" class="sr-only peer">

                        <span
                            class="flex items-center justify-center
                        px-4 py-3 rounded-xl border border-gray-200
                        bg-gray-50 text-gray-600 text-sm font-semibold
                        transition-colors
                        peer-checked:bg-pink-50
                        peer-checked:border-pink-500
                        peer-checked:text-pink-700
                        peer-focus-visible:ring-2
                        peer-focus-visible:ring-pink-500
                        hover:border-pink-300">
                            New Colour
                        </span>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="colour_mode" value="standard" x-model="colourMode" class="sr-only peer">

                        <span
                            class="flex items-center justify-center
                        px-4 py-3 rounded-xl border border-gray-200
                        bg-gray-50 text-gray-600 text-sm font-semibold
                        transition-colors
                        peer-checked:bg-pink-50
                        peer-checked:border-pink-500
                        peer-checked:text-pink-700
                        peer-focus-visible:ring-2
                        peer-focus-visible:ring-pink-500
                        hover:border-pink-300">
                            Standard (No Colour)
                        </span>
                    </label>

                </div>

                {{-- EXISTING COLOUR --}}
                <div x-show="colourMode === 'existing'" x-cloak class="mt-5">

                    <label for="colour_id" class="block font-semibold mb-2">
                        Select Colour
                    </label>

                    <div class="relative">

                        <select id="colour_id" name="colour_id" :disabled="colourMode !== 'existing'"
                            class="w-full appearance-none rounded-xl
                            border border-gray-300 bg-white
                            px-4 py-3 pr-12
                            focus:border-pink-500 focus:ring-2
                            focus:ring-pink-100 focus:outline-none
                            transition-colors cursor-pointer">

                            <option value="">Select a colour</option>

                            @foreach ($colours as $colour)
                                <option value="{{ $colour->id }}" @selected(old('colour_id', $variant->colour_id) == $colour->id)>
                                    {{ $colour->colour_name }}
                                </option>
                            @endforeach

                        </select>

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 text-gray-500 absolute
                            right-4 top-1/2 -translate-y-1/2
                            pointer-events-none"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>

                    </div>

                    @error('colour_id')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- NEW COLOUR --}}
                <div x-show="colourMode === 'new'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-5">

                    <div>
                        <label for="colour_name" class="block font-semibold mb-2">
                            New Colour Name
                        </label>

                        <input type="text" id="colour_name" name="colour_name" value="{{ old('colour_name') }}"
                            :disabled="colourMode !== 'new'"
                            class="w-full rounded-xl border border-gray-300
                            px-4 py-3 focus:border-pink-500
                            focus:ring-2 focus:ring-pink-100
                            focus:outline-none">

                        @error('colour_name')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="colour_hex" class="block font-semibold mb-2">
                            Hex Colour
                        </label>

                        <input type="text" id="colour_hex" name="colour_hex" value="{{ old('colour_hex') }}"
                            placeholder="#FF69B4" :disabled="colourMode !== 'new'"
                            class="w-full rounded-xl border border-gray-300
                            px-4 py-3 focus:border-pink-500
                            focus:ring-2 focus:ring-pink-100
                            focus:outline-none">

                        @error('colour_hex')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>

                @error('colour_mode')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- VARIANT DETAILS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- SKU --}}
                <div>
                    <label for="sku" class="block font-semibold mb-2">
                        SKU
                    </label>

                    <input type="text" id="sku" name="sku" value="{{ old('sku', $variant->sku) }}" required
                        class="w-full rounded-xl border border-gray-300
                        px-4 py-3 focus:border-pink-500
                        focus:ring-2 focus:ring-pink-100
                        focus:outline-none">

                    @error('sku')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- PRICE --}}
                <div>
                    <label for="price" class="block font-semibold mb-2">
                        Price (£)
                    </label>

                    <input type="number" id="price" name="price" value="{{ old('price', $variant->price) }}"
                        min="0" step="0.01" required
                        class="w-full rounded-xl border border-gray-300
                        px-4 py-3 focus:border-pink-500
                        focus:ring-2 focus:ring-pink-100
                        focus:outline-none">

                    @error('price')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- STOCK --}}
                <div>
                    <label for="stock_quantity" class="block font-semibold mb-2">
                        Stock Quantity
                    </label>

                    <input type="number" id="stock_quantity" name="stock_quantity"
                        value="{{ old('stock_quantity', $variant->stock_quantity) }}" min="0" step="1"
                        required
                        class="w-full rounded-xl border border-gray-300
                        px-4 py-3 focus:border-pink-500
                        focus:ring-2 focus:ring-pink-100
                        focus:outline-none">

                    @error('stock_quantity')
                        <p class="text-red-600 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- VARIANT IMAGE --}}
            <div>

                <label for="variant_image" class="block font-semibold mb-2">
                    Replace Variant Image
                </label>

                @if ($variant->variant_image)
                    <p class="text-sm text-gray-500 mb-3">
                        Current image:
                        <span class="font-medium text-gray-700">
                            {{ basename($variant->variant_image) }}
                        </span>
                    </p>
                @else
                    <p class="text-sm text-gray-500 mb-3">
                        No image currently assigned.
                    </p>
                @endif

                <input type="file" id="variant_image" name="variant_image" accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full rounded-xl border
                    border-gray-300 bg-white px-4 py-3
                    text-sm text-gray-700
                    file:mr-4 file:rounded-lg file:border-0
                    file:bg-pink-50 file:px-4 file:py-2
                    file:font-semibold file:text-pink-600
                    hover:file:bg-pink-100
                    file:cursor-pointer">

                @error('variant_image')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- FORM ACTIONS --}}
            <div class="flex flex-wrap items-center justify-end
            gap-3 pt-6 border-t border-gray-100">

                <a href="{{ route('admin.products.show', $variant->product) }}"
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
                    Save Changes
                </button>

            </div>

        </form>

    </section>

@endsection
