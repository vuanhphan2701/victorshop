@props(['faq'])

<details class="group bg-white border border-[#E3E8EF] rounded-[10px] overflow-hidden">
    <summary class="flex items-center justify-between gap-4 px-5 py-4 font-semibold text-base text-[#16202E] cursor-pointer hover:text-[#0068FF] transition-colors">
        <span>{{ $faq->question }}</span>
        <span class="w-6 h-6 rounded-[6px] bg-[#F5F7FA] border border-[#E3E8EF] inline-flex items-center justify-center text-sm text-[#16202E]/70 shrink-0 group-open:rotate-45 transition-transform">
            +
        </span>
    </summary>
    <div class="px-5 pb-4 pt-1 text-sm text-[#16202E]/80 leading-relaxed border-t border-[#E3E8EF]/60">
        {{ $faq->answer }}
    </div>
</details>
