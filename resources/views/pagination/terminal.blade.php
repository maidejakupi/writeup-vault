@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination"
         class="flex flex-col items-center justify-between gap-4 sm:flex-row">

        <p class="text-sm text-green-700">
            Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }}
            of {{ $paginator->total() }} results
        </p>

        <div class="flex flex-wrap items-center gap-1 text-sm">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="rounded border border-green-900 px-3 py-1 text-green-900">&laquo; prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="rounded border border-green-500/50 px-3 py-1 transition hover:bg-green-500 hover:text-gray-950">
                    &laquo; prev
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-green-700">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="rounded border border-green-500 bg-green-500 px-3 py-1 font-bold text-gray-950">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="rounded border border-green-500/50 px-3 py-1 transition hover:bg-green-500 hover:text-gray-950">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="rounded border border-green-500/50 px-3 py-1 transition hover:bg-green-500 hover:text-gray-950">
                    next &raquo;
                </a>
            @else
                <span class="rounded border border-green-900 px-3 py-1 text-green-900">next &raquo;</span>
            @endif
        </div>
    </nav>
@endif
