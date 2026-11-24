@extends('layouts.app')

@section('title', 'Home | Floofers')

@section('description', 'Discover colourful products for happy dogs.')

@section('content')

    {{-- HERO --}}
    <section
        class="relative flex w-full flex-col overflow-hidden
        bg-floofers-surface
        lg:aspect-[2/1] lg:flex-row lg:items-center lg:pt-20">

        {{-- DESKTOP BACKGROUND --}}
        <div class="absolute inset-0 hidden bg-center bg-no-repeat
            lg:block"
            style="background-image: url('{{ asset('images/hero.png') }}');
            background-size: 100% 100%;">
        </div>

        {{-- MOBILE HERO IMAGE --}}
        <div class="relative w-full overflow-hidden lg:hidden">

            <img src="{{ asset('images/hero.png') }}" alt="Colourful Floofers dog wearing pink heart-shaped sunglasses"
                class="aspect-square w-full object-cover object-[95%_center]">

        </div>

        {{-- HERO CONTENT --}}
        <div
            class="relative z-10 mx-auto w-full max-w-7xl
            px-5 pt-6 pb-10
            sm:px-8
            lg:py-0">

            <div class="mx-auto max-w-xl text-center
                lg:mx-0 lg:text-left">

                {{-- HEADING --}}
                <h1
                    class="font-kalam text-4xl font-bold
                    leading-tight text-floofers-dark
                    sm:text-5xl lg:text-6xl">

                    Good Dogs.<br>

                    <span class="text-floofers-pink">
                        Questionable<br>
                        Hair Choices.
                    </span>

                </h1>

                {{-- DESCRIPTION --}}
                <p
                    class="mx-auto mt-4 max-w-md font-inter
                    text-base text-floofers-dark
                    sm:text-lg
                    lg:mx-0 lg:mt-6 lg:text-xl">

                    Vibrant, pet-safe colour for dogs
                    who were born to stand out.

                </p>

                {{-- BUTTONS --}}
                <div
                    class="mt-6 flex flex-wrap items-center
                    justify-center gap-3
                    lg:mt-8 lg:justify-start lg:gap-6">

                    <x-floofers-button href="/shop">
                        SHOP NOW
                    </x-floofers-button>

                    <x-floofers-button href="{{ url('/how-it-works') }}" variant="secondary">

                        HOW IT WORKS

                    </x-floofers-button>

                </div>

            </div>

        </div>

    </section>

    {{-- USP --}}
    <x-usp />

    {{-- FEATURED PRODUCTS --}}
    <x-featured-products />

    {{-- GLITTER BANNER --}}
    <x-glitter-banner />

    {{-- GALLERY --}}
    <x-floofers-gallery />

@endsection
