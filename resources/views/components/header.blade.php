@php
    $crateCount = array_sum(session('crate', []));
@endphp

<header class="fixed inset-x-0 top-0 z-50 bg-floofers-surface/50 px-8 py-4 backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between">

        <a href="/" aria-label="Floofers homepage">

            <!-- logo laravel asset helper function that generates the img url -->
            <img src="{{ asset('images/logo/logo-text.png') }}" alt="Floofers" class="h-16 w-auto">
        </a>

        <div class="flex gap-28 font-kalam text-xl font-semibold uppercase">
            <a href="/products">Shop</a>
            <a href="/about">How it works</a>
            <a href="/colour-guide">Colour Guide</a>
        </div>

        <div class="flex gap-8">

            <a href="{{ auth()->check()
                ? (auth()->user()->is_admin
                    ? route('admin.index')
                    : route('account.index'))
                : route('login') }}"
                aria-label="{{ auth()->check() && auth()->user()->is_admin
                    ? 'Admin dashboard'
                    : (auth()->check()
                        ? 'My account'
                        : 'Log in') }}"
                title="{{ auth()->check() && auth()->user()->is_admin
                    ? 'Admin Dashboard'
                    : (auth()->check()
                        ? 'My Account'
                        : 'Log In') }}"
                class="hover:text-pink-500 transition-colors">
                <x-lucide-user-round class="h-7 w-7" stroke-width="2" />
            </a>

            <a href="{{ route('crate.index') }}"
                class="relative inline-flex items-center cursor-pointer hover:text-pink-500 transition-colors"
                aria-label="View crate ({{ $crateCount }} items)">

                {{-- KEEP YOUR EXISTING BASKET ICON HERE --}}
                <i class="fa-solid fa-basket-shopping text-2xl"></i>

                @if ($crateCount > 0)
                    <span
                        class="absolute -top-2 -right-3
                   bg-pink-600 text-white
                   text-xs font-bold
                   min-w-5 h-5 px-1
                   rounded-full
                   flex items-center justify-center">
                        {{ $crateCount }}
                    </span>
                @endif

            </a>
        </div>

    </nav>
</header>
