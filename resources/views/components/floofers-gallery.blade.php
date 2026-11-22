<section id="floofers-gallery" class="scroll-mt-24 bg-floofers-cream py-16">
    <!-- Heading -->
    <div class="mx-auto max-w-7xl px-8 text-center">

        <h2 class="font-kalam text-5xl font-bold text-floofers-dark">
            Show Us Your
            <span class="text-floofers-pink">#FLOOFERS</span>
        </h2>



    </div>

    <!-- Full-width carousel -->
    <div class="swiper floofers-swiper mt-10 w-full">

        <div class="swiper-wrapper">

            @for ($i = 1; $i <= 10; $i++)
                <div class="swiper-slide">

                    <button type="button" class="floofers-gallery-image block w-full cursor-pointer"
                        aria-label="Enlarge Floofers gallery image {{ $i }}">
                        <img src="{{ asset('images/gallery/IMG-' . $i . '.png') }}"
                            alt="Colourful Floofers dog {{ $i }}"
                            class="aspect-square w-full rounded-xl object-cover">
                    </button>

                </div>
            @endfor

        </div>

    </div>

    <!-- Lightbox -->
    <div id="floofers-lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/85 p-6"
        role="dialog" aria-modal="true" aria-label="Expanded Floofers photograph">

        <button id="floofers-lightbox-close" type="button"
            class="absolute right-8 top-8 cursor-pointer text-4xl text-white" aria-label="Close photograph">
            &times;
        </button>

        <img id="floofers-lightbox-image" src="" alt="Expanded Floofers gallery photograph"
            class="max-h-[85vh] max-w-full rounded-xl object-contain">

    </div>
    <div class="mx-auto mt-10 max-w-7xl px-8 text-center">
        <p class="mt-3 font-inter text-2xl font-semibold text-floofers-pink">
            Fabulous fur deserves the spotlight
        </p>
    </div>

</section>
