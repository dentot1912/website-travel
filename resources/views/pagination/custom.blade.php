@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center mt-6 space-x-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-4 py-2 text-base text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">«</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-base text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded-lg">«</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-4 py-2 text-base text-gray-500">...</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-4 py-2 text-base bg-blue-600 text-white font-semibold rounded-lg">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-4 py-2 text-base text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded-lg">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 text-base text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded-lg">»</a>
        @else
            <span class="px-4 py-2 text-base text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">»</span>
        @endif
    </nav>
@endif
