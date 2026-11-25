@props(['plan', 'service', 'defaultDuration' => 1, 'zaloPhone' => '0901809114', 'useDurationSwitcher' => false])

@php
    $initialPrice = $useDurationSwitcher ? $plan->getPriceForDuration($defaultDuration) : $plan->primary_price;
    $initialFormatted = $useDurationSwitcher ? $plan->getFormattedPriceForDuration($defaultDuration) : $plan->formatted_primary_price;
    $isPro = $plan->tier === \App\Models\ServicePlan::TIER_PRO;
    $isVip = $plan->tier === \App\Models\ServicePlan::TIER_VIP;
    $isOutOfStock = $plan->isOutOfStock();
    $planImageUrl = $plan->image_url ?? $service->logo_url;
@endphp

<div
    data-plan-card
    data-multi-duration="{{ $useDurationSwitcher ? '1' : '0' }}"
    data-out-of-stock="{{ $isOutOfStock ? '1' : '0' }}"
    data-tier="{{ $plan->tier }}"
    data-price-1m="{{ $plan->formatted_price_1m }}"
    data-price-3m="{{ $plan->formatted_price_3m }}"
    data-price-12m="{{ $plan->formatted_price_12m }}"
    data-raw-price-1m="{{ $plan->price_1m ?? '' }}"
    data-raw-price-3m="{{ $plan->price_3m ?? '' }}"
    data-raw-price-12m="{{ $plan->price_12m ?? '' }}"
    class="flex flex-col justify-between bg-white rounded-[12px] p-5 sm:p-6 border {{ $isPro ? 'border-[#0068FF]' : 'border-[#E3E8EF]' }} hover:border-[#0068FF] transition-colors"
>
    <div>
        <!-- Top Badges: Tier + Duration + Stock -->
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="px-2 py-0.5 text-xs font-semibold uppercase tracking-wider rounded-[6px] border {{ $isVip ? 'bg-[#16202E] text-white border-[#16202E]' : ($isPro ? 'bg-[#0068FF] text-white border-[#0068FF]' : 'bg-[#F5F7FA] text-[#16202E]/80 border-[#E3E8EF]') }}">
                    {{ strtoupper($plan->tier) }}
                </span>
                @if(!empty($plan->duration_label))
                    <span class="px-2 py-0.5 text-xs font-medium text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                        {{ $plan->duration_label }}
                    </span>
                @endif
            </div>

            <!-- Stock Badge -->
            <span class="px-2 py-0.5 text-xs font-semibold rounded-[6px] border {{ $isOutOfStock ? 'bg-[#F5F7FA] text-[#16202E]/50 border-[#E3E8EF]' : 'bg-[#F5F7FA] text-[#16202E] border-[#E3E8EF]' }}">
                {{ $plan->stock_display }}
            </span>
        </div>

        <!-- Plan Image + Plan Title -->
        <div class="flex items-start gap-3">
            @if($planImageUrl)
                <img
                    src="{{ $planImageUrl }}"
                    alt="{{ $plan->name }}"
                    loading="lazy"
                    class="w-10 h-10 rounded-[8px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1 shrink-0 mt-0.5"
                >
            @else
                <div
                    class="w-10 h-10 rounded-[8px] bg-[#F5F7FA] border border-[#E3E8EF] text-[#16202E] font-bold text-sm inline-flex items-center justify-center shrink-0 mt-0.5"
                    aria-hidden="true"
                >
                    {{ $service->initial_letter }}
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <h3 class="text-base sm:text-lg font-bold text-[#16202E] leading-snug">
                    {{ $plan->name }}
                </h3>
                @if(!empty($plan->warranty_label))
                    <p class="text-xs font-medium text-[#0068FF] mt-0.5">
                        {{ $plan->warranty_label }}
                    </p>
                @endif
            </div>
        </div>

        @if($plan->description)
            <p class="text-sm text-[#16202E]/75 mt-2.5 leading-relaxed">
                {{ $plan->description }}
            </p>
        @endif

        <div class="mt-4 pb-4 border-b border-[#E3E8EF]">
            <div class="flex items-baseline gap-1.5 flex-wrap">
                <span data-plan-price-display class="text-2xl font-bold text-[#0068FF]">
                    {{ $initialFormatted }}
                </span>
                <span data-plan-duration-label class="text-sm text-[#16202E]/70">
                    @if($useDurationSwitcher)
                        {{ $initialPrice ? "/ {$defaultDuration} tháng" : 'Báo giá trực tiếp qua Zalo' }}
                    @elseif(!empty($plan->duration_label) && $initialPrice)
                        / {{ $plan->duration_label }}
                    @elseif(!$initialPrice)
                        Báo giá trực tiếp qua Zalo
                    @endif
                </span>
            </div>
        </div>

        @if(!empty($plan->features) && is_array($plan->features))
            <ul class="mt-4 space-y-2 text-sm text-[#16202E]/85">
                @foreach($plan->features as $feature)
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#0068FF] shrink-0 mt-1" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-5 pt-3">
        <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone }}">
            @csrf
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="service_plan_id" value="{{ $plan->id }}">
            <input type="hidden" name="duration" value="{{ $defaultDuration }}">

            <button
                type="submit"
                class="w-full h-11 px-4 rounded-[8px] font-semibold text-sm transition-colors cursor-pointer inline-flex items-center justify-center gap-2 {{ ($initialPrice && !$isOutOfStock) ? 'bg-[#0068FF] text-white hover:bg-[#0055D4]' : 'bg-[#F5F7FA] text-[#16202E] border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF]' }}"
            >
                <span data-plan-btn-text>
                    @if($isOutOfStock)
                        Đặt trước qua Zalo
                    @elseif($initialPrice)
                        Mua qua Zalo
                    @else
                        Hỏi giá qua Zalo
                    @endif
                </span>
            </button>
        </form>
    </div>
</div>
