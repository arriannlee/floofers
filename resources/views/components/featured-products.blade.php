@php
    $featuredProducts = [
        [
            'name' => 'Floofers Shampoo',
            'image' => 'images/products/shampoo/flo-sha-pnk.webp',
            'url' => '/shop?type=2',
        ],
        [
            'name' => 'Floofers Gel',
            'image' => 'images/products/stain-gel/flo-gel-red.webp',
            'url' => '/shop?type=7',
        ],
        [
            'name' => 'Floofers Glitter',
            'image' => 'images/products/glitter-gel/flo-gli-org.webp',
            'url' => '/shop?type=6',
        ],
    ];
@endphp

<style>
    @keyframes floofers-bounce-left {

        0%,
        100% {
            transform: translateX(0);
        }

        50% {
            transform: translateX(-4px);
        }
    }

    @keyframes floofers-bounce-right {

        0%,
        100% {
            transform: translateX(0);
        }

        50% {
            transform: translateX(4px);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .floofers-arrow-left {
            animation: floofers-bounce-left 1.5s ease-in-out infinite;
        }

        .floofers-arrow-right {
            animation: floofers-bounce-right 1.5s ease-in-out infinite;
        }
    }
</style>

<section class="border-y-2 border-floofers-pink
    bg-[#FFF0F6] py-12
    lg:border-0 lg:bg-floofers-cream lg:py-20">

    <div
        class="mx-auto grid max-w-7xl grid-cols-1
        items-center gap-8 px-5
        sm:px-8
        lg:grid-cols-4 lg:gap-12">

        {{-- INTRODUCTION --}}
        <div class="text-center lg:text-left">

            <h2 class="font-kalam text-3xl font-bold
                text-floofers-dark sm:text-4xl">

                Pick Your Pup's Personality

            </h2>

            <p class="mt-4 font-inter text-base
                text-floofers-dark lg:text-lg">

                From pretty in pink to outrageously orange.
                Find their perfect shade.

            </p>

        </div>

        {{-- DESKTOP PRODUCTS --}}
        @foreach ($featuredProducts as $product)
            <div class="hidden text-center lg:block">

                <div
                    class="flex h-56 items-center justify-center
                    overflow-hidden rounded-2xl bg-img-bg">

                    <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}"
                        class="h-full w-full object-contain">

                </div>

                <h3 class="mt-4 mb-4 font-inter font-semibold">
                    {{ $product['name'] }}
                </h3>

                <x-floofers-button :href="$product['url']">
                    SHOP NOW
                </x-floofers-button>

            </div>
        @endforeach

        {{-- MOBILE CAROUSEL --}}
        <div x-data="{
            current: 1,
            total: {{ count($featuredProducts) }},
            animate: true,
            moving: false,
            touchStart: 0,
            products: @js($featuredProducts),
        
            get activeIndex() {
                return (this.current - 1 + this.total) % this.total;
            },
        
            get activeProduct() {
                return this.products[this.activeIndex];
            },
            next() {
                if (this.moving) return;
        
                this.moving = true;
                this.animate = true;
                this.current++;
                this.finishWithoutMotion();
            },
        
            previous() {
                if (this.moving) return;
        
                this.moving = true;
                this.animate = true;
                this.current--;
                this.finishWithoutMotion();
            },
        
            goTo(index) {
                if (this.moving || this.current === index) return;
        
                this.moving = true;
                this.animate = true;
                this.current = index;
                this.finishWithoutMotion();
            },
        
            finishWithoutMotion() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.resetPosition();
                }
            },
        
            resetPosition() {
                this.animate = false;
        
                if (this.current === 0) {
                    this.current = this.total;
                } else if (this.current === this.total + 1) {
                    this.current = 1;
                }
        
                this.$nextTick(() => {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            this.animate = true;
                            this.moving = false;
                        });
                    });
                });
            },
        
            handleSwipe(event) {
                const difference =
                    this.touchStart - event.changedTouches[0].clientX;
        
                if (difference > 50) {
                    this.next();
                } else if (difference < -50) {
                    this.previous();
                }
            }
        }" role="region" aria-label="Featured products carousel"
            @keydown.left.prevent="previous()" @keydown.right.prevent="next()" class="relative min-w-0 lg:hidden">

            <div class="relative flex items-center gap-2">

                {{-- PREVIOUS ARROW --}}
                <button type="button" @click="previous()" aria-label="Previous product"
                    class="floofers-arrow-left flex h-10 w-8
                    shrink-0 items-center justify-center
                    text-floofers-pink cursor-pointer">

                    <x-lucide-chevron-left class="h-8 w-8" stroke-width="2.5" />

                </button>

                {{-- CAROUSEL VIEWPORT --}}
                <div class="min-w-0 flex-1 overflow-hidden touch-pan-y"
                    @touchstart.passive="touchStart = $event.touches[0].clientX"
                    @touchend.passive="handleSwipe($event)">

                    {{-- SLIDING TRACK --}}
                    <div class="flex"
                        :class="animate
                            ?
                            'transition-transform duration-500 ease-in-out motion-reduce:transition-none' :
                            'transition-none'"
                        :style="`transform: translateX(-${current * 100}%)`" @transitionend.self="resetPosition()">

                        @php
                            $carouselProducts = array_merge([end($featuredProducts)], $featuredProducts, [
                                reset($featuredProducts),
                            ]);
                        @endphp

                        @foreach ($carouselProducts as $index => $product)
                            <div class="w-full shrink-0 text-center px-1" :inert="current !== {{ $index }}"
                                :aria-hidden="current !== {{ $index }}">

                                {{-- PRODUCT IMAGE --}}
                                <div
                                    class="flex h-56 items-center
                                    justify-center overflow-hidden
                                    rounded-2xl border-2
                                    border-floofers-pink bg-white
                                    sm:h-72">

                                    <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}"
                                        class="h-full w-full object-contain">

                                </div>


                            </div>
                        @endforeach

                    </div>

                </div>

                {{-- NEXT ARROW --}}
                <button type="button" @click="next()" aria-label="Next product"
                    class="floofers-arrow-right flex h-10 w-8
                    shrink-0 items-center justify-center

                    text-floofers-pink cursor-pointer">

                    <x-lucide-chevron-right class="h-8 w-8" stroke-width="2.5" />

                </button>

            </div>
            {{-- STATIONARY PRODUCT DETAILS --}}
            <div class="mt-4 text-center">

                {{-- FADING PRODUCT NAME --}}
                <div class="relative flex h-8 items-center justify-center">

                    @foreach ($featuredProducts as $index => $product)
                        <h3 x-show="activeIndex === {{ $index }}"
                            x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-150"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak
                            class="absolute inset-x-0 font-inter
                font-semibold text-floofers-dark
                motion-reduce:transition-none">

                            {{ $product['name'] }}

                        </h3>
                    @endforeach

                </div>

                {{-- STATIONARY SHOP BUTTON --}}
                <div class="mt-4">

                    <x-floofers-button href="/shop?type=2" x-bind:href="activeProduct.url">

                        SHOP NOW

                    </x-floofers-button>

                </div>

            </div>
            {{-- PAGINATION DOTS --}}
            <div class="mt-6 flex items-center justify-center gap-1">

                @foreach ($featuredProducts as $index => $product)
                    <button type="button" @click="goTo({{ $index + 1 }})" aria-label="View {{ $product['name'] }}"
                        :aria-current="((current - 1 + total) % total) === {{ $index }} ? 'true' : 'false'"
                        class="flex h-8 w-8 items-center
                        justify-center cursor-pointer">

                        <span class="h-2.5 w-2.5 rounded-full transition-colors"
                            :class="((current - 1 + total) % total) === {{ $index }}
                                ?
                                'bg-floofers-pink' :
                                'bg-floofers-pink/25'">
                        </span>

                    </button>
                @endforeach

            </div>

        </div>

    </div>

</section>
