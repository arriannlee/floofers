<header class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6">

        <div class="min-h-20 flex flex-wrap items-center justify-between gap-4 py-3">

            {{-- BRANDING --}}
            <a href="{{ route('admin.index') }}" class="flex items-center gap-3 group">


                <div class="leading-tight">
                    <span class="block text-xl font-bold text-gray-900">
                        Floofers
                    </span>

                    <span class="block text-[10px] font-semibold tracking-[0.2em] text-pink-600">
                        ADMIN PANEL
                    </span>
                </div>

            </a>

            {{-- ADMIN NAVIGATION --}}
            <nav aria-label="Admin navigation" class="flex flex-wrap items-center gap-6 text-sm font-semibold">

                <a href="{{ route('admin.index') }}" @class([
                    'transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs('admin.index'),
                    'text-gray-600' => !request()->routeIs('admin.index'),
                ])>
                    Dashboard
                </a>

                <a href="{{ route('admin.orders.index') }}" @class([
                    'transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs('admin.orders.*'),
                    'text-gray-600' => !request()->routeIs('admin.orders.*'),
                ])>
                    Orders
                </a>

                <a href="{{ route('admin.inventory') }}" @class([
                    'transition-colors hover:text-pink-600',
                    'text-pink-600' => request()->routeIs('admin.inventory'),
                    'text-gray-600' => !request()->routeIs('admin.inventory'),
                ])>
                    Inventory
                </a>

                <span class="h-5 border-l border-gray-200"></span>



                {{-- VIEW SHOP --}}
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                    class="flex items-center gap-2 text-gray-500 hover:text-pink-600 transition-colors">
                    View Shop
                    <span aria-hidden="true">↗</span>
                </a>


                {{-- DIVIDER --}}
                <span class="h-5 border-l border-gray-200" aria-hidden="true"></span>

                {{-- SIGN OUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex items-center gap-2 text-gray-500 hover:text-pink-600 transition-colors cursor-pointer">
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
