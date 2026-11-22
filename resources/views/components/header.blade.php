@php
    $crateCount = array_sum(session('crate', []));

    $accountUrl = auth()->check()
        ? (auth()->user()->is_admin
            ? route('admin.index')
            : route('account.index'))
        : route('login');

    $accountLabel = auth()->check() ? (auth()->user()->is_admin ? 'Admin Dashboard' : 'My Account') : 'Log In';
@endphp

<header x-data="{
    mobileOpen: false,
    visible: true,
    lastScroll: 0,
    scrollThreshold: 8,

    init() {
        this.lastScroll = Math.max(0, window.scrollY);
    },

    handleScroll() {
        const currentScroll = Math.max(0, window.scrollY);
        const difference = currentScroll - this.lastScroll;

        // Always show at the top or while mobile menu is open
        if (currentScroll < 100 || this.mobileOpen) {
            this.visible = true;
            this.lastScroll = currentScroll;
            return;
        }

        // Ignore tiny scroll movements
        if (Math.abs(difference) < this.scrollThreshold) {
            return;
        }

        // Scroll down = hide, scroll up = show
        this.visible = difference < 0;
        this.lastScroll = currentScroll;
    }
}" @scroll.window="handleScroll()" @keydown.escape.window="mobileOpen = false"
    class="fixed inset-x-0 top-0 z-50 px-4 pt-4
           transition-transform duration-200 ease-in-out
           motion-reduce:transition-none
           sm:px-6 lg:pt-5"
    :class="visible || mobileOpen ?
        'translate-y-0' :
        '-translate-y-full'">

    <nav aria-label="Main navigation"
        class="mx-auto flex w-full max-w-6xl items-center justify-between
               gap-4 rounded-full border-2 border-floofers-pink
               bg-[#FFF5FA]/95 px-5 py-2
               shadow-lg shadow-pink-200/30 backdrop-blur-md
               md:px-7 lg:px-9">

        {{-- Logo --}}
        <a href="/" aria-label="Floofers homepage" class="shrink-0">
            <img src="{{ asset('images/logo/logo-text.png') }}" alt="Floofers" class="h-12 w-auto sm:h-14">
        </a>

        {{-- Desktop Navigation --}}
        <div
            class="hidden items-center uppercase gap-24 font-kalam text-xl
                   font-bold text-floofers-dark
                   lg:flex xl:gap-20">

            <a href="/shop"
                class="relative top-[2px] transition-colors
                       hover:text-floofers-pink
                       {{ request()->is('products*') ? 'text-floofers-pink' : '' }}">
                Shop
            </a>

            <a href="{{ route('how-it-works') }}"
                class="relative top-[2px] transition-colors
                       hover:text-floofers-pink
                       {{ request()->routeIs('how-it-works') ? 'text-floofers-pink' : '' }}">
                How It Works
            </a>

            <a href="{{ url('/') }}#floofers-gallery">
                #Floofers
            </a>

        </div>

        {{-- Account, Crate and Mobile Menu --}}
        <div class="flex shrink-0 items-center gap-5 text-floofers-dark sm:gap-6">

            {{-- Account --}}
            <a href="{{ $accountUrl }}" aria-label="{{ $accountLabel }}" title="{{ $accountLabel }}"
                class="transition-colors hover:text-floofers-pink">
                <x-lucide-user-round class="h-6 w-6 sm:h-7 sm:w-7" stroke-width="2" />
            </a>

            {{-- Crate --}}
            <a href="{{ route('crate.index') }}" aria-label="View crate ({{ $crateCount }} items)"
                class="relative inline-flex items-center
                       transition-colors hover:text-floofers-pink">
                <i class="fa-solid fa-basket-shopping text-xl sm:text-2xl"></i>

                @if ($crateCount > 0)
                    <span
                        class="absolute -right-3 -top-2 flex h-5 min-w-5
                               items-center justify-center rounded-full
                               bg-floofers-pink px-1 text-xs
                               font-bold text-white">
                        {{ $crateCount }}
                    </span>
                @endif
            </a>

            {{-- Mobile Menu Toggle --}}
            <button type="button"
                class="inline-flex items-center justify-center
                       transition-colors hover:text-floofers-pink
                       lg:hidden"
                @click="mobileOpen = !mobileOpen; visible = true" :aria-expanded="mobileOpen.toString()"
                aria-controls="floofers-mobile-menu" aria-label="Toggle navigation menu">
                <x-lucide-menu x-show="!mobileOpen" class="h-7 w-7" stroke-width="2" />

                <x-lucide-x x-show="mobileOpen" x-cloak class="h-7 w-7" stroke-width="2" />
            </button>

        </div>

    </nav>

    {{-- Mobile Navigation --}}
    <div id="floofers-mobile-menu" x-show="mobileOpen" x-cloak @click.outside="mobileOpen = false"
        class="mx-auto mt-3 w-full max-w-6xl rounded-3xl
               border-2 border-floofers-pink bg-[#FFF5FA]
               p-5 shadow-xl shadow-pink-200/30 lg:hidden">

        <div class="flex flex-col gap-4 font-kalam text-xl font-bold uppercase text-floofers-dark">

            <a href="/shop" class="hover:text-floofers-pink">
                Shop
            </a>

            <a href="{{ route('how-it-works') }}" class="hover:text-floofers-pink">
                How It Works
            </a>

            <a href="{{ url('/') }}#floofers-gallery" class="hover:text-floofers-pink">
                #Floofers
            </a>

        </div>

    </div>

</header>
