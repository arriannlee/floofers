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
                        <span class="text-floofers-pink">Questionable<br>
                            Hair Choices.</span><br>
                    </h1>




                    <!-- Description -->
                    <p class="mt-6 max-w-md font-inter text-xl text-floofers-dark">
                        Vibrant, pet-safe colour for dogs
                        who were born to stand out.
                    </p>

                    <!-- Buttons -->
                    <div class="mt-8 flex gap-6">

                        <x-floofers-button href="/shop">
                            SHOP NOW
                        </x-floofers-button>

                        <x-floofers-button href="{{ url('/how-it-works') }}" variant="secondary">
                            HOW IT WORKS </x-floofers-button>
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
