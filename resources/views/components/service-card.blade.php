@props(['service'])

<a
    href="{{ route('services.show', $service->slug) }}"
    class="group flex flex-col justify-between bg-white border border-[#E3E8EF] rounded-[12px] p-4 hover:border-[#0068FF] transition-colors"
>
    <div>
        <div class="flex items-start justify-between gap-2 mb-3">
            <!-- Logo or neutral initial avatar (never hotlinked) -->
            @if($service->logo_url)
                <img
                    src="{{ $service->logo_url }}"
                    alt="Logo {{ $service->name }}"
                    loading="lazy"
                    class="w-11 h-11 rounded-[10px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1.5 shrink-0"
                >
            @else
                <div
                    class="w-11 h-11 rounded-[10px] bg-[#F5F7FA] border border-[#E3E8EF] text-[#16202E] font-bold text-base inline-flex items-center justify-center shrink-0"
                    aria-hidden="true"
                >
                    {{ $service->initial_letter }}
                </div>
            @endif

            @if(!empty($service->badge))
                <span class="inline-block px-2 py-0.5 text-xs font-medium text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                    {{ $service->badge }}
                </span>
            @endif
        </div>

        <h3 class="font-semibold text-base text-[#16202E] group-hover:text-[#0068FF] transition-colors line-clamp-1">
            {{ $service->name }}
        </h3>

        @if($service->category)
            <p class="text-xs text-[#16202E]/60 mt-0.5 line-clamp-1">
                {{ $service->category->name }}
            </p>
        @endif
    </div>

    <div class="mt-4 pt-3 border-t border-[#E3E8EF] flex items-center justify-between gap-2">
        <span class="text-sm font-semibold {{ $service->min_price ? 'text-[#0068FF]' : 'text-[#16202E]/80' }}">
            {{ $service->formatted_min_price }}
        </span>
        <span class="text-xs font-medium text-[#0068FF] group-hover:underline">
            Xem các gói
        </span>
    </div>
</a>
