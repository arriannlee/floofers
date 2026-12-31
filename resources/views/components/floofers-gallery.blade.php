<section id="floofers-gallery" x-data="{
        photo: null,
        trigger: null,
        open(button) {
            this.trigger = button;
            this.photo = button.querySelector('img').src;
            this.$nextTick(() => this.$refs.close.focus());
        },
        close() {
            this.photo = null;
            this.trigger.focus();
        },
    }" @keydown.escape.window="photo && close()" class="relative scroll-mt-24 overflow-hidden
    bg-floofers-surface py-10 lg:py-16">

    {{-- BACKGROUND --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">

        <div class="absolute -left-20 top-16 h-72 w-72
            rounded-full bg-floofers-pink/20 blur-3xl">
        </div>

        <div class="absolute -right-20 bottom-0 h-80 w-80
            rounded-full bg-cyan-400/25 blur-3xl">
        </div>

        <div class="absolute right-1/4 top-16 h-32 w-32
            rounded-full bg-fuchsia-300/30 blur-2xl">
        </div>

    </div>

    {{-- GALLERY CONTENT --}}
    <div class="relative z-10">

        {{-- HEADING --}}
        <div class="mx-auto max-w-7xl px-5 text-center sm:px-8">

            <h2
                class="font-kalam text-3xl font-bold
                leading-tight text-floofers-dark
                sm:text-4xl lg:text-5xl">

                Show Us Your

                <span class="block text-floofers-pink lg:inline">
                    #FLOOFERS
                </span>

            </h2>

            <p class="mt-3 font-inter text-base font-medium
                text-floofers-dark sm:text-lg lg:text-xl">

                Fabulous fur deserves the spotlight

            </p>

        </div>

        {{-- FULL-WIDTH CAROUSEL --}}
        <div class="swiper floofers-swiper mt-8 w-full lg:mt-10">

            <div class="swiper-wrapper">

                @for ($i = 1; $i <= 10; $i++)
                    <div class="swiper-slide">

                        <button type="button" @click="open($el)"
                            class="floofers-gallery-image group block
                            w-full cursor-pointer overflow-hidden
                            rounded-2xl border-2 border-floofers-pink
                            bg-white p-1.5"
                            aria-label="Enlarge Floofers gallery image {{ $i }}">

                            <div class="overflow-hidden rounded-xl">

                                <img src="{{ asset('images/gallery/IMG-' . $i . '.png') }}"
                                    alt="Colourful Floofers dog {{ $i }}"
                                    class="aspect-[4/5] w-full object-cover
                                    transition-transform duration-300
                                    motion-safe:group-hover:scale-105
                                    lg:aspect-square">

                            </div>

                            {{-- SOCIAL STYLE FOOTER --}}
                            <div
                                class="flex items-center justify-between
                                px-2 py-3 text-floofers-pink">

                                <div class="flex items-center gap-3">

                                    <i class="fa-regular fa-heart" aria-hidden="true"></i>

                                    <i class="fa-solid fa-paw" aria-hidden="true"></i>

                                </div>

                                <i class="fa-solid fa-expand text-sm" aria-hidden="true"></i>

                            </div>

                        </button>

                    </div>
                @endfor

            </div>

        </div>

        {{-- GALLERY FOOTER --}}
        <div class="mx-auto mt-6 max-w-7xl px-5
            text-center lg:mt-8">

            <div class="flex items-center justify-center
                gap-2 text-floofers-pink">

                <i class="fa-brands fa-instagram text-2xl" aria-hidden="true"></i>

                <span class="font-kalam text-xl font-bold">
                    #FLOOFERS
                </span>

            </div>

            <p class="mt-2 font-inter text-sm text-floofers-dark
                lg:text-base">

                A little colour. A lot of personality.

            </p>



        </div>

    </div>

    {{-- LIGHTBOX --}}
    <div id="floofers-lightbox" class="fixed inset-0 z-[100] hidden items-center
        justify-center bg-black/85 p-6"
        role="dialog" aria-modal="true" aria-label="Expanded Floofers photograph"
        :class="{ 'hidden': !photo, 'flex': photo }" @click.self="close()">

        <button id="floofers-lightbox-close" type="button" x-ref="close" @click="close()"
            class="absolute right-6 top-6 cursor-pointer
            text-4xl text-white lg:right-8 lg:top-8"
            aria-label="Close photograph">

            &times;

        </button>

        <img id="floofers-lightbox-image" :src="photo" alt="Expanded Floofers gallery photograph"
            class="max-h-[85vh] max-w-full rounded-xl object-contain">

    </div>

</section>
