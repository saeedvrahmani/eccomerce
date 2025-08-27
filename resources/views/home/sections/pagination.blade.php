@if ($paginator->hasPages())
    <ul class="flex justify-center space-x-2 mt-4">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="px-3 py-1 bg-gray-200 text-gray-500 rounded">قبلی</li>
        @else
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1 bg-blue-500 text-white rounded">
                    قبلی
                </a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="px-3 py-1 text-gray-500">{{ $element }}</li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="px-3 py-1 bg-blue-700 text-white rounded">{{ $page }}</li>
                    @else
                        <li>
                            <a href="{{ $url }}" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                {{ $page }}
                            </a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1 bg-blue-500 text-white rounded">
                    بعدی
                </a>
            </li>
        @else
            <li class="px-3 py-1 bg-gray-200 text-gray-500 rounded">بعدی</li>
        @endif
    </ul>
@endif

