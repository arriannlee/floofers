<header x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false" @click.outside="menuOpen = false"
    class="fixed top-0 inset-x-0 z-40 bg-white border-b border-gray-200">

    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="h-20 flex items-center justify-between gap-4">

            {{-- BRANDING --}}
            <a href="{{ route('admin.index') }}" class="flex items-center gap-3 group shrink-0">

                <div class="leading-tight">

                    <span class="block text-xl font-bold text-gray-900">
                        Floofers
                    </span>

                    <span class="block text-[10px] font-semibold tracking-[0.2em] text-pink-600">
                        ADMIN PANEL
                    </span>

                </div>

            </a>

            {{-- MOBILE MENU TOGGLE --}}
            <button type="button" @click="menuOpen = !menuOpen" x-bind:aria-expanded="menuOpen"
                x-bind:aria-label="menuOpen ? 'Close navigation' : 'Open navigation'" aria-controls="admin-navigation"
                class="lg:hidden flex items-center justify-center
                w-11 h-11 rounded-lg text-gray-700
                hover:bg-pink-50 hover:text-pink-600
                transition-colors cursor-pointer">

                {{-- HAMBURGER ICON --}}
                <svg x-show="!menuOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    aria-hidden="true">

                    <path d="M4 6h16M4 12h16M4 18h16" />

                </svg>

                {{-- CLOSE ICON --}}
                <svg x-show="menuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    aria-hidden="true">

                    <path d="M6 6l12 12M18 6L6 18" />

                </svg>

            </button>

            {{-- ADMIN NAVIGATION --}}
            <nav id="admin-navigation" aria-label="Admin navigation" x-bind:class="menuOpen ? 'flex' : 'hidden'"
                class="absolute top-full inset-x-0
                flex-col gap-1 bg-white
                border-b border-gray-200 shadow-lg
                px-4 py-4
                max-h-[calc(100dvh-5rem)] overflow-y-auto
                text-sm font-semibold
                lg:static lg:flex lg:flex-row lg:items-center
                lg:gap-6 lg:p-0 lg:border-0 lg:shadow-none
                lg:max-h-none lg:overflow-visible">

                {{-- DASHBOARD --}}
                <a href="{{ route('admin.index') }}" @click="menuOpen = false" @class([
                    'block px-3 py-3 rounded-lg lg:p-0 transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs('admin.index'),
                    'text-gray-600' => !request()->routeIs('admin.index'),
                ])>

                    Dashboard

                </a>

                {{-- ORDERS --}}
                <a href="{{ route('admin.orders.index') }}" @click="menuOpen = false" @class([
                    'block px-3 py-3 rounded-lg lg:p-0 transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs('admin.orders.*'),
                    'text-gray-600' => !request()->routeIs('admin.orders.*'),
                ])>

                    Orders

                </a>

                {{-- INVENTORY --}}
                <a href="{{ route('admin.inventory') }}" @click="menuOpen = false" @class([
                    'block px-3 py-3 rounded-lg lg:p-0 transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs(
                        'admin.inventory',
                        'admin.products.*',
                        'admin.variants.*'),
                    'text-gray-600' => !request()->routeIs(
                        'admin.inventory',
                        'admin.products.*',
                        'admin.variants.*'),
                ])>

                    Inventory

                </a>

                {{-- DIVIDER --}}
                <span class="my-2 border-t border-gray-200
                    lg:my-0 lg:h-5 lg:border-t-0 lg:border-l"
                    aria-hidden="true">
                </span>

                {{-- VIEW SHOP --}}
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" @click="menuOpen = false"
                    class="flex items-center gap-2
                    px-3 py-3 lg:p-0
                    text-gray-500 hover:text-pink-600
                    transition-colors">

                    View Shop

                    <span aria-hidden="true">↗</span>

                </a>

                {{-- DESKTOP DIVIDER --}}
                <span class="hidden lg:block h-5 border-l border-gray-200" aria-hidden="true">
                </span>

                {{-- SIGN OUT --}}
                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                        class="flex items-center gap-2
                        w-full px-3 py-3 lg:p-0
                        text-gray-500 hover:text-pink-600
                        transition-colors cursor-pointer">

                        Sign Out

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">

                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />

                        </svg>

                    </button>

                </form>

            </nav>

        </div>

    </div>

</header>
