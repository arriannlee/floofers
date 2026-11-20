@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col items-center gap-4 mt-10">

        {{-- RESULT COUNT --}}
        <p class="text-sm text-gray-500">
            Showing {{ $paginator->firstItem() }}
            to {{ $paginator->lastItem() }}
            of {{ $paginator->total() }} products
        </p>

        {{-- PAGE CONTROLS --}}
        <div class="flex items-center justify-center gap-3">

            {{-- PREVIOUS --}}
            @if ($paginator->onFirstPage())
                <span
                    class="w-10 h-10 flex items-center justify-center
                             border-2 border-gray-200 rounded-lg
                             text-gray-300 cursor-not-allowed">
                    &lsaquo;
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"
                    class="w-10 h-10 flex items-center justify-center
                          border-2 border-pink-500 rounded-lg
                          text-pink-600 font-bold hover:bg-pink-50">
                    &lsaquo;
                </a>
            @endif

            {{-- PAGE NUMBERS --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-gray-400">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                class="w-10 h-10 flex items-center justify-center
                                         bg-pink-600 border-2 border-pink-600
                                         rounded-lg text-white font-bold">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                                class="w-10 h-10 flex items-center justify-center
                                      border-2 border-pink-500 rounded-lg
                                      text-pink-600 font-bold hover:bg-pink-50">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- NEXT --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"
                    class="w-10 h-10 flex items-center justify-center
                          border-2 border-pink-500 rounded-lg
                          text-pink-600 font-bold hover:bg-pink-50">
                    &rsaquo;
                </a>
            @else
                <span
                    class="w-10 h-10 flex items-center justify-center
                             border-2 border-gray-200 rounded-lg
                             text-gray-300 cursor-not-allowed">
                    &rsaquo;
                </span>
            @endif

        </div>
    </nav>
@endif
