@if ($paginator->hasPages())
    <nav class="flex items-center justify-between flex-wrap gap-3">
        <p class="text-sm text-gray-500">
            Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }} {{ $itemLabel ?? 'registos' }}
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="h-8 w-8 flex items-center justify-center rounded-lg text-gray-300">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="h-8 w-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="h-8 w-8 flex items-center justify-center text-gray-400 text-sm">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="h-8 w-8 flex items-center justify-center rounded-lg bg-brand-600 text-white text-sm font-medium">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="h-8 w-8 flex items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 text-sm transition-colors">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="h-8 w-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </a>
            @else
                <span class="h-8 w-8 flex items-center justify-center rounded-lg text-gray-300">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
