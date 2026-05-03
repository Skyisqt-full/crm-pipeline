@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Пагинация" class="flex items-center justify-between gap-3 text-xs">
        <div class="hidden text-crm-muted sm:block">
            Показаны {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} из {{ $paginator->total() }}
        </div>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-md border border-crm-border bg-slate-50 px-2.5 py-1 font-semibold text-slate-400">Назад</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md border border-crm-border bg-white px-2.5 py-1 font-semibold text-crm-text hover:border-crm-primary/40 hover:text-crm-primary">Назад</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1.5 text-crm-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="rounded-md bg-crm-primary px-2.5 py-1 font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-md border border-crm-border bg-white px-2.5 py-1 font-semibold text-crm-text hover:border-crm-primary/40 hover:text-crm-primary">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md border border-crm-border bg-white px-2.5 py-1 font-semibold text-crm-text hover:border-crm-primary/40 hover:text-crm-primary">Дальше</a>
            @else
                <span class="rounded-md border border-crm-border bg-slate-50 px-2.5 py-1 font-semibold text-slate-400">Дальше</span>
            @endif
        </div>
    </nav>
@endif
