<footer class="border-t-2 border-floofers-pink bg-[#FFF1F8] px-6 py-12 sm:px-8">

    <div class="mx-auto flex max-w-7xl flex-col items-center">

        {{-- Floofers Logo --}}
        <a href="/" aria-label="Floofers homepage">
            <img src="{{ asset('images/logo/logo-icon-text.png') }}" alt="Floofers - For the fabulously furry"
                class="h-auto w-64 sm:w-72">
        </a>


        {{-- Social Icons --}}
        <div class="mt-8 flex items-center justify-center gap-8 text-floofers-pink">

            <a href="#" aria-label="Pinterest"
                class="transition-all duration-200 hover:-translate-y-1 hover:text-pink-600">
                <i class="fa-brands fa-pinterest-p text-3xl"></i>
            </a>

            <a href="#" aria-label="TikTok"
                class="transition-all duration-200 hover:-translate-y-1 hover:text-pink-600">
                <i class="fa-brands fa-tiktok text-3xl"></i>
            </a>

            <a href="#" aria-label="Instagram"
                class="transition-all duration-200 hover:-translate-y-1 hover:text-pink-600">
                <i class="fa-brands fa-instagram text-3xl"></i>
            </a>

        </div>

        {{-- Subtle Divider --}}
        <div class="mt-10 h-px w-full max-w-xl bg-floofers-pink/20"></div>

        {{-- Copyright --}}
        <p class="mt-6 text-center font-inter text-sm text-floofers-pink/80">
            © {{ date('Y') }} Floofers. All rights reserved.
        </p>

    </div>

</footer>
