@props(['plan', 'service', 'defaultDuration' => 1, 'zaloPhone' => '0901809114'])

@php
    $initialPrice = $plan->getPriceForDuration($defaultDuration);
    $initialFormatted = $plan->getFormattedPriceForDuration($defaultDuration);
    $isPro = $plan->tier === \App\Models\ServicePlan::TIER_PRO;
@endphp

<div
    data-plan-card
    data-tier="{{ $plan->tier }}"
    data-price-1m="{{ $plan->formatted_price_1m }}"
    data-price-3m="{{ $plan->formatted_price_3m }}"
    data-price-12m="{{ $plan->formatted_price_12m }}"
    data-raw-price-1m="{{ $plan->price_1m ?? '' }}"
    data-raw-price-3m="{{ $plan->price_3m ?? '' }}"
    data-raw-price-12m="{{ $plan->price_12m ?? '' }}"
    class="flex flex-col justify-between bg-white rounded-[12px] p-6 border {{ $isPro ? 'border-[#0068FF]' : 'border-[#E3E8EF]' }}"
>
    <div>
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/70">
                {{ strtoupper($plan->tier) }}
            </span>
            @if($isPro)
                <span class="px-2.5 py-0.5 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                    Được chọn nhiều
                </span>
            @endif
        </div>

        <h3 class="text-xl font-bold text-[#16202E]">
            {{ $plan->name }}
        </h3>

        @if($plan->description)
            <p class="text-sm text-[#16202E]/75 mt-1.5 min-h-[40px]">
                {{ $plan->description }}
            </p>
        @endif

        <div class="mt-5 pb-5 border-b border-[#E3E8EF]">
            <div class="flex items-baseline gap-1.5">
                <span data-plan-price-display class="text-2xl font-bold text-[#0068FF]">
                    {{ $initialFormatted }}
                </span>
                <span data-plan-duration-label class="text-sm text-[#16202E]/70">
                    {{ $initialPrice ? "/ {$defaultDuration} tháng" : 'Báo giá trực tiếp qua Zalo' }}
                </span>
            </div>
        </div>

        @if(!empty($plan->features) && is_array($plan->features))
            <ul class="mt-5 space-y-2.5 text-sm text-[#16202E]/85">
                @foreach($plan->features as $feature)
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#0068FF] shrink-0 mt-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-6 pt-4">
        <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone }}">
            @csrf
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="service_plan_id" value="{{ $plan->id }}">
            <input type="hidden" name="duration" value="{{ $defaultDuration }}">

            <button
                type="submit"
                class="w-full h-11 px-4 rounded-[8px] font-semibold text-sm transition-colors cursor-pointer inline-flex items-center justify-center gap-2 {{ $isPro ? 'bg-[#0068FF] text-white hover:bg-[#0055D4]' : 'bg-[#F5F7FA] text-[#16202E] border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF]' }}"
            >
                <span data-plan-btn-text>{{ $initialPrice ? 'Mua qua Zalo' : 'Hỏi giá qua Zalo' }}</span>
            </button>
        </form>
    </div>
</div>
