@extends('layouts.app')

@section('title', 'Home | Floofers')

@section('description', 'Discover colourful products for happy dogs.')

@section('content')

    <section class="relative flex aspect-[2/1] w-full items-center bg-center bg-no-repeat pt-20"
        style="background-image: url('{{ asset('images/hero.png') }}'); background-size: 100% 100%;">
        <div class="mx-auto w-full max-w-7xl px-8">

            <div class="max-w-xl">
                <!-- Hero Content -->
                <div class="max-w-2xl">

                    <!-- Heading -->
                    <h1 class="font-kalam text-6xl font-bold leading-tight text-floofers-dark">
                        Good Dogs.<br>
                        Questionable<br>
                        Hair Choices.
                    </h1>

                    <!-- Description -->
                    <p class="mt-6 max-w-md font-inter text-xl text-floofers-dark">
                        Vibrant, pet-safe colour for dogs
                        who were born to stand out.
                    </p>

                    <!-- Buttons -->
                    <div class="mt-8 flex gap-6">

                        <a href="/shop"
                            class="rounded-xl bg-floofers-pink px-8 py-4 font-kalam text-xl font-bold text-white transition-colors hover:bg-pink-600">
                            SHOP NOW
                        </a>

                        <a href="/how-it-works"
                            class="rounded-xl border-2 border-floofers-dark px-8 py-4 font-kalam text-xl font-bold text-floofers-dark transition-colors hover:bg-white/70">
                            HOW IT WORKS
                        </a>

                    </div>

                </div>

            </div>
        </div>


    </section>
    {{-- import usp --}}
    <x-usp />
    <x-featured-products />
    <x-glitter-banner />
    <x-floofers-gallery />
@endsection
