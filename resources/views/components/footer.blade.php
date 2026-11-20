<footer class="bg-gray-900 px-8 py-16 text-white">

    <div class="mx-auto flex max-w-7xl flex-col items-center">

        <!-- Floofers Logo -->
        <img src="{{ asset('images/logo/logo-icon-text.png') }}" alt="Floofers - For the fabulously furry"
            class="h-auto w-80">

        <!-- Social Icons -->
        <div class="mt-8 flex items-center justify-center gap-8 text-floofers-pink">
            <a href="#" aria-label="Pinterest" class="transition-colors hover:text-white">
                <i class="fa-brands fa-pinterest-p text-4xl"></i>
            </a>

            <a href="#" aria-label="TikTok" class="transition-colors hover:text-white">
                <i class="fa-brands fa-tiktok text-4xl"></i>
            </a>

            <a href="#" aria-label="Instagram" class="transition-colors hover:text-white">
                <i class="fa-brands fa-instagram text-4xl"></i>
            </a>

        </div>

        <!-- Copyright -->
        <p class="mt-12 text-center text-sm text-gray-400 font-floofers-cream">
            © {{ date('Y') }} Floofers. All rights reserved.
        </p>

    </div>

</footer>
