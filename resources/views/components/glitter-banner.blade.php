<section class="bg-floofers-cream px-5 py-8 lg:px-0 lg:py-12">

    <div
        class="relative mx-auto max-w-7xl overflow-hidden
        rounded-2xl border-2 border-floofers-pink
        bg-[#FFF0F6]
        lg:rounded-xl lg:border-0">

        {{-- DESKTOP BANNER IMAGE --}}
        <img src="{{ asset('images/floofersglitterbanner.png') }}" alt="Floofers colourful dog hair glitter collection"
            class="hidden h-auto w-full lg:block">

        {{-- MOBILE BANNER IMAGE --}}
        <img src="{{ asset('images/floofersglitterbanne-mobile.png') }}"
            alt="Floofers colourful dog hair glitter collection" class="block h-auto w-full lg:hidden">

        {{-- BANNER CONTENT --}}
        <div
            class="relative flex items-center justify-center
            px-5 pt-6 pb-8
            sm:px-8
            lg:absolute lg:inset-0 lg:justify-end
            lg:px-16 lg:py-0">

            <div class="w-full max-w-sm text-center">

                {{-- HEADING --}}
                <h2
                    class="font-kalam text-3xl font-bold
                    leading-tight text-floofers-dark
                    sm:text-4xl">

                    Unleash Their<br>
                    Inner Sparkle

                </h2>

                {{-- DESCRIPTION --}}
                <p
                    class="mt-4 mb-6 font-inter text-base
                    text-floofers-dark
                    lg:mb-4 lg:text-lg">

                    Because ordinary fur is so last season.
                    Add a little sparkle to every wag!

                </p>

                {{-- SHOP BUTTON --}}
                <x-floofers-button href="/shop?type=6">
                    SHOP NOW
                </x-floofers-button>

            </div>

        </div>

    </div>

</section>
