<section class="bg-floofers-cream py-20">

    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-8 lg:grid-cols-4">

        <!-- Introduction -->
        <div>
            <h2 class="font-kalam text-4xl font-bold text-floofers-dark">
                Pick Your Pup's Personality
            </h2>

            <p class="mt-4 font-inter text-lg text-floofers-dark">
                From pretty in pink to outrageously orange.
                Find their perfect shade.
            </p>
        </div>

        <!-- Product 1 -->
        <div class="text-center">
            <div class="flex h-56 items-center justify-center overflow-hidden rounded-2xl bg-img-bg">
                <img src="{{ asset('images/products/shampoo/flo-sha-pnk.webp') }}" alt="Floofers Shampoo"
                    class="h-full w-full object-contain">
            </div>

            <h3 class="mt-4 mb-4 font-inter font-semibold">Floofers Shampoo</h3>

            <x-floofers-button href="/shop?type=2">
                SHOP NOW
            </x-floofers-button>
        </div>

        <!-- Product 2 -->
        <div class="text-center">
            <div class="flex h-56 items-center justify-center overflow-hidden rounded-2xl bg-img-bg">
                <img src="{{ asset('images/products/stain-gel/flo-gel-red.webp') }}" alt="Floofers Gel"
                    class="h-full w-full object-contain">
            </div>

            <h3 class="mt-4 mb-4 font-inter font-semibold">Floofers Gel</h3>

            <x-floofers-button href="/shop?type=7">
                SHOP NOW
            </x-floofers-button>
        </div>

        <!-- Product 3 -->
        <div class="text-center">
            <div class="flex h-56 items-center justify-center overflow-hidden rounded-2xl bg-img-bg">
                <img src="{{ asset('images/products/glitter-gel/flo-gli-org.webp') }}" alt="Floofers Glitter"
                    class="h-full w-full object-contain">
            </div>

            <h3 class="mt-4 mb-4 font-inter font-semibold">Floofers Glitter</h3>

            <x-floofers-button href="/shop?type=6">
                SHOP NOW
            </x-floofers-button>
        </div>
    </div>

</section>
