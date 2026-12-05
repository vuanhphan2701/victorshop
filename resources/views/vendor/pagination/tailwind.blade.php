@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Phân trang" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-xs text-[#16202E]/70">
            Hiển thị
            <span class="font-semibold text-[#16202E]">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-[#16202E]">{{ $paginator->lastItem() }}</span>
            trong tổng
            <span class="font-semibold text-[#16202E]">{{ $paginator->total() }}</span>
            kết quả
        </div>

        <div class="inline-flex flex-wrap items-center gap-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 text-xs font-medium text-[#16202E]/35 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] cursor-not-allowed select-none">
                    ‹ Trước
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 text-xs font-medium text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[6px] transition-colors"
                >
                    ‹ Trước
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 text-xs text-[#16202E]/50 select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 text-xs font-bold text-white bg-[#0068FF] border border-[#0068FF] rounded-[6px]">
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                class="inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 text-xs font-medium text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[6px] transition-colors"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 text-xs font-medium text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[6px] transition-colors"
                >
                    Sau ›
                </a>
            @else
                <span class="inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 text-xs font-medium text-[#16202E]/35 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] cursor-not-allowed select-none">
                    Sau ›
                </span>
            @endif
        </div>
    </nav>
@endif
