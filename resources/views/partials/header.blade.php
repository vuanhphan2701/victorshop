<header class="sticky top-0 z-30 bg-white border-b border-[#E3E8EF]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-[#16202E] font-bold text-xl tracking-tight">
                <img
                    src="{{ asset('logo.png') }}"
                    alt="{{ $siteName ?? 'VictorShop' }}"
                    class="w-9 h-9 rounded-[8px] object-cover border border-[#E3E8EF] shrink-0"
                >
                <span>{{ $siteName ?? 'VictorShop' }}</span>
            </a>

            <!-- Search Form (Desktop & Tablet inline) -->
            <form action="{{ route('home') }}#services" method="GET" class="order-3 w-full md:order-2 md:w-auto md:flex-1 md:max-w-md">
                @if(!empty($activeCategorySlug))
                    <input type="hidden" name="category" value="{{ $activeCategorySlug }}">
                @endif
                <div class="relative flex items-center">
                    <label for="header-search-input" class="sr-only">Tìm dịch vụ</label>
                    <input
                        id="header-search-input"
                        type="search"
                        name="q"
                        value="{{ request('q', '') }}"
                        placeholder="Tìm dịch vụ: ChatGPT, Cursor, Canva, Netflix..."
                        class="w-full h-10 pl-3.5 pr-20 text-sm bg-[#F5F7FA] text-[#16202E] placeholder-[#16202E]/50 border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="absolute right-1.5 h-7 px-3 text-xs font-medium text-[#16202E] bg-white border border-[#E3E8EF] rounded-[6px] hover:border-[#0068FF] hover:text-[#0068FF] transition-colors cursor-pointer"
                    >
                        Tìm
                    </button>
                </div>
            </form>

            <!-- Right CTA: Tra cứu đơn + Bảo hành + Nhắn Zalo -->
            <div class="order-2 md:order-3 flex items-center gap-3.5">
                <a href="{{ route('orders.lookup') }}" class="text-xs sm:text-sm font-semibold text-[#16202E]/85 hover:text-[#0068FF] transition-colors">
                    Tra cứu đơn
                </a>

                <a href="{{ route('policy') }}" class="hidden sm:inline-block text-sm font-medium text-[#16202E]/80 hover:text-[#0068FF] transition-colors">
                    Bảo hành
                </a>

                <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone ?? '0901809114' }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Nhắn Zalo</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
