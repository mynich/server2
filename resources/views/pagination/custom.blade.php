@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Постраничная навигация">
        <ul>
            {{-- Назад --}}
            @if ($paginator->onFirstPage())
                <li class="disabled"><span>&laquo; Назад</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Назад</a></li>
            @endif

            {{-- Номера страниц --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="disabled"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Вперёд --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Вперёд &raquo;</a></li>
            @else
                <li class="disabled"><span>Вперёд &raquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
