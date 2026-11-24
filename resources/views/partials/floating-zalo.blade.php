<div class="fixed bottom-5 right-5 z-40">
    <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone ?? '0901809114' }}">
        @csrf
        <button
            type="submit"
            aria-label="Chat Zalo {{ $zaloPhone ?? '0901809114' }}"
            class="inline-flex items-center gap-2.5 h-12 px-4 bg-[#0068FF] hover:bg-[#0055D4] text-white font-semibold text-sm rounded-[12px] shadow-sm border border-[#0068FF] transition-colors cursor-pointer"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <span>Zalo {{ $zaloPhone ?? '0901809114' }}</span>
        </button>
    </form>
</div>
