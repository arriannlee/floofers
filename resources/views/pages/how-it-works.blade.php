@extends('layouts.app')

@section('title', 'How It Works | Floofers')
@section('description', 'Learn how to use Floofers colourful dog grooming products and unleash your pup’s personality.')

@section('content')

    {{-- ========================================
     HERO
======================================== --}}
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-pink-100 via-[#fff7fc] to-cyan-100">

        {{-- Decorative paint-inspired shapes --}}
        <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>
        <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 lg:grid-cols-2 lg:py-32">
            {{-- Hero text --}}
            <div class="text-center lg:text-left">

                <h1 class="mt-5 font-kalam text-5xl font-bold leading-tight text-floofers-dark sm:text-6xl xl:text-7xl">
                    Great Colour.<br>
                    <span class="text-floofers-pink">Zero Boring.</span><br>
                </h1>

                <p class="mx-auto mt-7 max-w-lg font-inter text-lg leading-relaxed text-floofers-dark lg:mx-0">
                    A little prep, a splash of colour and a whole lot of personality.
                    Discover how to create your pup's fabulous new look.
                </p>

                <div class="mt-9 flex flex-wrap justify-center gap-4 lg:justify-start">
                    <x-floofers-button href="#the-steps">
                        SHOW ME HOW!
                    </x-floofers-button>

                    <x-floofers-button href="{{ url('/shop') }}" variant="secondary">
                        SHOP FLOOFERS
                    </x-floofers-button>
                </div>

            </div>

            {{-- Visual feature --}}

            {{-- Hero image --}}
            <div class="relative mt-8 mx-auto w-full max-w-lg lg:ml-auto lg:mr-0 lg:translate-x-8">
                <div
                    class="absolute -inset-4 rounded-[3rem] bg-gradient-to-br from-floofers-pink/30 to-cyan-300/30 blur-2xl">
                </div>

                <div class="relative overflow-hidden rounded-[2.5rem] border-4 border-white shadow-xl">

                    <img src="{{ asset('images/gallery/IMG-8.png') }}" alt="White poodle with pink coloured heart"
                        class="aspect-[4/5] w-full object-cover object-center">

                </div>

                {{-- Decorative label --}}
                <div
                    class="absolute -bottom-5 left-1/2 -translate-x-1/2 rotate-[-3deg] whitespace-nowrap rounded-xl bg-floofers-pink px-6 py-3 shadow-lg">

                    <span class="font-kalam text-xl font-bold text-white">
                        GET YOUR FLOOF ON!
                    </span>

                </div>

            </div>


        </div>

    </section>


    {{-- ========================================
     INTRODUCTION
======================================== --}}
    <section class="bg-white px-6 py-20 text-center">

        <div class="mx-auto max-w-4xl">

            <span class="font-kalam text-2xl font-bold text-floofers-pink">
                ✦ A LITTLE COLOUR GOES A LONG WAY ✦
            </span>

            <h2 class="mt-5 font-kalam text-4xl font-bold text-floofers-dark md:text-5xl">
                From Everyday Pup to
                <span class="text-floofers-pink">Extraordinary Floof!</span>
            </h2>

            <p class="mx-auto mt-6 max-w-2xl font-inter text-lg leading-relaxed text-gray-600">
                Whether you're adding a playful pop of colour or going all out
                with sparkle, getting started is simple.
                Follow the steps below and always check the instructions
                for your chosen Floofers product.
            </p>

        </div>

    </section>



    {{-- ========================================
    STEP 1 - PREP YOUR PUP
======================================== --}}
    <section id="the-steps" class="overflow-hidden bg-[#fff1f8] px-6 py-16 md:py-20">

        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2">

            {{-- Step 1 Image --}}
            <div class="relative mx-auto aspect-[5/4] w-full max-w-xl
                    overflow-hidden rounded-[2.5rem]">

                <img src="{{ asset('images/steps/step-1.jpeg') }}" alt="Floofers dog enjoying a bubble bath"
                    class="h-full w-full object-cover" loading="lazy">

            </div>

            {{-- Step 1 Text --}}
            <div>

                <span class="font-kalam text-6xl font-bold text-floofers-pink/50">
                    01
                </span>

                <h2 class="mt-3 font-kalam text-5xl font-bold text-floofers-dark">
                    Prep Your Pup
                </h2>

                <p class="mt-6 max-w-xl font-inter text-lg leading-relaxed text-gray-700">
                    Every fabulous transformation starts with a little preparation.
                    Make sure your pup is comfortable, brush through their coat
                    and get everything ready before you begin.
                </p>

                <div class="mt-8 space-y-4 font-inter text-gray-700">

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Brush through the coat to remove tangles.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Read the instructions for your chosen product.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Prepare your workspace and keep your pup relaxed.</p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- ========================================
    STEP 2 - LET THE COLOUR BEGIN
======================================== --}}
    <section class="overflow-hidden bg-white px-6 py-16 md:py-20">

        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2">

            {{-- Step 2 Text --}}
            <div class="order-2 lg:order-1">

                <span class="font-kalam text-6xl font-bold text-cyan-400/60">
                    02
                </span>

                <h2 class="mt-3 font-kalam text-5xl font-bold text-floofers-dark">
                    Let The Colour Begin!
                </h2>

                <p class="mt-6 max-w-xl font-inter text-lg leading-relaxed text-gray-700">
                    Pick your perfect shade and let your pup's personality shine.
                    From vibrant colour to fabulous sparkle, every look starts
                    with a little creativity.
                </p>

                <div class="mt-8 space-y-4 font-inter text-gray-700">

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-cyan-500">✓</span>
                        <p>Choose the product and colour you'd like to use.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-cyan-500">✓</span>
                        <p>Follow the application directions on the product.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-cyan-500">✓</span>
                        <p>Keep the product away from sensitive areas.</p>
                    </div>

                </div>



            </div>

            {{-- Step 2 Image --}}
            <div
                class="order-1 relative mx-auto aspect-[5/4] w-full
                    max-w-xl overflow-hidden rounded-[2.5rem] lg:order-2">

                <img src="{{ asset('images/steps/step-2.jpeg') }}" alt="Floofers colourful dog grooming makeover"
                    class="h-full w-full object-cover" loading="lazy">

            </div>

        </div>

    </section>


    {{-- ========================================
    STEP 3 - FLAUNT THAT FLOOF
======================================== --}}
    <section class="overflow-hidden bg-[#fff1f8] px-6 py-16 md:py-20">

        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2">

            {{-- Step 3 Image --}}
            <div class="relative mx-auto aspect-[5/4] w-full max-w-xl
                    overflow-hidden rounded-[2.5rem]">

                <img src="{{ asset('images/steps/step-3.png') }}" alt="Floofers dog showing off its colourful finished look"
                    class="h-full w-full object-cover" loading="lazy">

            </div>

            {{-- Step 3 Text --}}
            <div>

                <span class="font-kalam text-6xl font-bold text-floofers-pink/50">
                    03
                </span>

                <h2 class="mt-3 font-kalam text-5xl font-bold text-floofers-dark">
                    Flaunt That Floof!
                </h2>

                <p class="mt-6 max-w-xl font-inter text-lg leading-relaxed text-gray-700">
                    Complete the finishing steps for your product,
                    admire your colourful creation and get ready
                    to show off that fabulous floof!
                </p>

                <div class="mt-8 space-y-4 font-inter text-gray-700">

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Finish according to the product instructions.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Make sure your pup is comfortable and happy.</p>
                    </div>

                    <div class="flex items-start gap-4">
                        <span class="font-kalam text-2xl font-bold text-floofers-pink">✓</span>
                        <p>Capture the look and share your colourful creation!</p>
                    </div>

                </div>

            </div>

        </div>

    </section>





    {{-- ========================================
     PRODUCT GUIDE
======================================== --}}


    {{-- Explore Floofers Products --}}
    <section class="bg-white px-6 py-20">

        <div class="mx-auto max-w-7xl">

            {{-- Section Heading --}}
            <div class="mb-14 text-center">

                <span class="font-kalam text-xl font-bold text-floofers-pink">
                    FIND YOUR FLOOF
                </span>

                <h2 class="mt-4 font-kalam text-4xl font-bold text-floofers-dark md:text-5xl">
                    Different Products.
                    <span class="text-floofers-pink">
                        Endless Personality.
                    </span>
                </h2>

                <p class="mx-auto mt-5 max-w-2xl font-inter text-lg text-gray-600">
                    Choose your favourite way to add a little colour
                    to your pup's world.
                </p>

            </div>

            {{-- Product Cards --}}
            <div class="grid gap-8 md:grid-cols-3">

                {{-- Colour Shampoo --}}
                <article
                    class="group overflow-hidden rounded-3xl
                       border border-pink-100 bg-[#FFF5FA]
                       transition-all duration-300
                       hover:-translate-y-2 hover:shadow-xl
                       hover:shadow-pink-100/60">

                    {{-- White Image Panel --}}
                    <div class="p-5 pb-0">

                        <div
                            class="flex h-64 items-center justify-center
                               overflow-hidden rounded-2xl
                               bg-white p-5">

                            <img src="{{ asset('images/products/shampoo/flo-sha-pnk.webp') }}"
                                alt="Floofers Pink Colour Shampoo"
                                class="h-full w-full object-contain
                                   transition-transform duration-300
                                   group-hover:scale-105"
                                loading="lazy">

                        </div>

                    </div>

                    {{-- Product Details --}}
                    <div class="px-7 pb-8 pt-6 text-center">

                        <h3 class="font-kalam text-3xl font-bold text-floofers-dark">
                            Colour Shampoo
                        </h3>

                        <p class="mt-4 font-inter leading-relaxed text-gray-600">
                            For pups who love making a splash.
                            Follow the shampoo instructions for
                            application, washing and rinsing.
                        </p>

                    </div>

                </article>

                {{-- Colour Gel --}}
                <article
                    class="group overflow-hidden rounded-3xl
                       border border-orange-100 bg-[#FFF8F0]
                       transition-all duration-300
                       hover:-translate-y-2 hover:shadow-xl
                       hover:shadow-orange-100/60">

                    {{-- White Image Panel --}}
                    <div class="p-5 pb-0">

                        <div
                            class="flex h-64 items-center justify-center
                               overflow-hidden rounded-2xl
                               bg-white p-5">

                            <img src="{{ asset('images/products/stain-gel/flo-gel-org.webp') }}"
                                alt="Floofers Orange Colour Gel"
                                class="h-full w-full object-contain
                                   transition-transform duration-300
                                   group-hover:scale-105"
                                loading="lazy">

                        </div>

                    </div>

                    {{-- Product Details --}}
                    <div class="px-7 pb-8 pt-6 text-center">

                        <h3 class="font-kalam text-3xl font-bold text-floofers-dark">
                            Colour Gel
                        </h3>

                        <p class="mt-4 font-inter leading-relaxed text-gray-600">
                            Get creative with colourful styling.
                            Follow the gel instructions for
                            application and removal.
                        </p>

                    </div>

                </article>

                {{-- Glitter Gel --}}
                <article
                    class="group overflow-hidden rounded-3xl
                       border border-cyan-100 bg-[#F0FCFF]
                       transition-all duration-300
                       hover:-translate-y-2 hover:shadow-xl
                       hover:shadow-cyan-100/60">

                    {{-- White Image Panel --}}
                    <div class="p-5 pb-0">

                        <div
                            class="flex h-64 items-center justify-center
                               overflow-hidden rounded-2xl
                               bg-white p-5">

                            <img src="{{ asset('images/products/glitter-gel/flo-gli-blu.webp') }}"
                                alt="Floofers Blue Glitter Gel"
                                class="h-full w-full object-contain
                                   transition-transform duration-300
                                   group-hover:scale-105"
                                loading="lazy">

                        </div>

                    </div>

                    {{-- Product Details --}}
                    <div class="px-7 pb-8 pt-6 text-center">

                        <h3 class="font-kalam text-3xl font-bold text-floofers-dark">
                            Glitter Gel
                        </h3>

                        <p class="mt-4 font-inter leading-relaxed text-gray-600">
                            Because ordinary fur is so last season.
                            Add sparkle according to your
                            product's application instructions.
                        </p>

                    </div>

                </article>

            </div>


            </p>

        </div>

    </section>




    {{-- ========================================
     FINAL CTA
======================================== --}}

    {{-- Final Call to Action --}}
    <section class="relative overflow-hidden bg-white px-5 py-16 sm:px-8 lg:py-24">

        {{-- Background decorative glows --}}
        {{-- <div
            class="pointer-events-none absolute -left-20 top-0
               h-72 w-72 rounded-full bg-floofers-pink/10 blur-3xl">
        </div>

        <div
            class="pointer-events-none absolute -right-20 bottom-0
               h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl">
        </div> --}}

        {{-- Main CTA container --}}
        <div
            class="relative mx-auto grid max-w-7xl items-center
               gap-10 overflow-hidden rounded-[2.5rem]
               border-2 border-floofers-pink
               bg-gradient-to-br from-[#FFF1F8]
               via-[#FFF8FC] to-[#DDFBFC]
               px-7 py-12 shadow-xl shadow-pink-100/50
               sm:px-12 lg:grid-cols-2 lg:gap-16
               lg:px-16 lg:py-16">

            {{-- Decorative circles --}}
            <div
                class="pointer-events-none absolute -right-12 -top-16
                   h-64 w-64 rounded-full bg-floofers-pink/10 blur-2xl">
            </div>

            <div
                class="pointer-events-none absolute -bottom-20 left-1/3
                   h-64 w-64 rounded-full bg-cyan-300/20 blur-2xl">
            </div>

            {{-- Left: Content --}}
            <div class="relative z-10 text-center lg:text-left">

                <span class="font-kalam text-lg font-bold
                       uppercase text-floofers-pink">
                    ✦ READY FOR A MAKEOVER? ✦
                </span>

                <h2
                    class="mt-5 font-kalam text-4xl font-bold
                       leading-tight text-floofers-dark
                       sm:text-5xl lg:text-6xl">
                    Good Dogs Deserve
                    <span class="block text-floofers-pink">
                        Great Colour!
                    </span>
                </h2>

                <p
                    class="mx-auto mt-6 max-w-lg font-inter
                       text-lg leading-relaxed text-floofers-dark
                       lg:mx-0">
                    Find your pup's signature shade.
                    A little colour, a lot of personality,
                    and absolutely zero boring.
                </p>

                {{-- CTA Buttons --}}
                <div class="mt-9 flex flex-wrap justify-center
                       gap-4 lg:justify-start">

                    <a href="{{ url('/products') }}"
                        class="inline-flex min-h-14 items-center
                           justify-center rounded-xl border-2
                           border-transparent bg-floofers-pink
                           px-8 pt-4 pb-3 font-kalam text-xl
                           font-bold text-white
                           transition-colors duration-200
                           hover:bg-pink-600">
                        SHOP NOW
                    </a>



                </div>

            </div>

            {{-- Right: Floofers Visual --}}
            <div class="relative z-10 mx-auto w-full max-w-md lg:ml-auto">

                {{-- Image frame --}}
                <div
                    class="relative overflow-hidden rounded-[2rem]
                       border-4 border-white bg-white
                       shadow-xl shadow-pink-200/40">

                    <img src="{{ asset('images/gallery/IMG-11.png') }}"
                        alt="Colourful Floofers dog showing off its makeover" class="aspect-[4/4] w-full object-cover"
                        loading="lazy">

                </div>

                {{-- Floating label --}}
                <div
                    class="absolute -bottom-4 left-1/2
                       -translate-x-1/2 -rotate-2
                       whitespace-nowrap rounded-xl
                       bg-floofers-pink px-6 py-3
                       shadow-lg shadow-pink-200/50">

                    <span class="font-kalam text-lg font-bold text-white">
                        BORN TO STAND OUT!
                    </span>

                </div>

            </div>

        </div>

    </section>


@endsection
