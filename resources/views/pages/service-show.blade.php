@extends('layouts.app')

@php
    $siteName = $settings['site_name'] ?? 'VictorShop';
    $zaloPhone = $settings['zalo_phone'] ?? '0901809114';
    $metaDesc = $service->short_description ?: "Mua gói dịch vụ và tài khoản {$service->name} tại {$siteName}. Bảo hành trọn thời hạn, nhận tài khoản nhanh qua Zalo {$zaloPhone}.";
@endphp

@section('title', $service->name . ' — Bảng giá các gói dịch vụ | ' . $siteName)
@section('meta_description', $metaDesc)
@if($service->logo_url)
    @section('og_image', $service->logo_url)
@endif

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-[#16202E]/70 mb-6 flex items-center flex-wrap gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-[#0068FF]">Trang chủ</a>
            <span>/</span>
            @if($service->category)
                <a href="{{ route('home', ['category' => $service->category->slug]) }}#services" class="hover:text-[#0068FF]">
                    {{ $service->category->name }}
                </a>
                <span>/</span>
            @endif
            <span class="text-[#16202E] font-medium">{{ $service->name }}</span>
        </nav>

        <!-- Service Header Info -->
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-6 sm:p-8 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    @if($service->logo_url)
                        <img
                            src="{{ $service->logo_url }}"
                            alt="Logo {{ $service->name }}"
                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-[12px] object-contain bg-white border border-[#E3E8EF] p-2 shrink-0"
                        >
                    @else
                        <div
                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-[12px] bg-white border border-[#E3E8EF] text-[#16202E] font-bold text-2xl inline-flex items-center justify-center shrink-0"
                            aria-hidden="true"
                        >
                            {{ $service->initial_letter }}
                        </div>
                    @endif

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl sm:text-3xl font-bold text-[#16202E]">
                                {{ $service->name }}
                            </h1>
                            @if(!empty($service->badge))
                                <span class="px-2.5 py-0.5 text-xs font-semibold text-[#0068FF] bg-white border border-[#E3E8EF] rounded-[6px]">
                                    {{ $service->badge }}
                                </span>
                            @endif
                        </div>

                        @if($service->short_description)
                            <p class="text-sm sm:text-base text-[#16202E]/80 mt-1.5 max-w-2xl">
                                {{ $service->short_description }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Direct Inquiry Button for this Service -->
                <div class="shrink-0">
                    <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center h-11 px-5 text-sm font-semibold text-[#0068FF] bg-white border border-[#0068FF] hover:bg-[#0068FF] hover:text-white rounded-[8px] transition-colors cursor-pointer"
                        >
                            Tư vấn gói {{ $service->name }} qua Zalo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-[#16202E]">
                Danh sách các gói {{ $service->name }} ({{ $plans->count() }} gói)
            </h2>
            <p class="text-sm text-[#16202E]/70 mt-0.5">
                Chọn đúng loại gói bạn cần rồi bấm "Mua qua Zalo" để nhận tài khoản.
            </p>
        </div>

        <!-- Plans Grid -->
        @if($plans->isEmpty())
            <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-8 text-center mb-10">
                <p class="text-base font-semibold text-[#16202E]">
                    Hiện dịch vụ {{ $service->name }} đang cập nhật bảng gói chi tiết.
                </p>
                <p class="text-sm text-[#16202E]/70 mt-1">
                    Vui lòng bấm nút "Tư vấn gói {{ $service->name }} qua Zalo" ở trên để nhân viên báo giá trực tiếp các loại gói đang sẵn hàng.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
                @foreach($plans as $plan)
                    <x-plan-card
                        :plan="$plan"
                        :service="$service"
                        :zaloPhone="$zaloPhone"
                    />
                @endforeach
            </div>
        @endif

        <!-- Detailed Description & Warranty Notice -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-[#E3E8EF] rounded-[12px] p-6">
                <h2 class="text-lg font-bold text-[#16202E] mb-3">
                    Thông tin chi tiết dịch vụ {{ $service->name }}
                </h2>
                <div class="text-sm sm:text-base text-[#16202E]/85 leading-relaxed whitespace-pre-line">{{ $service->description ?: "Gói dịch vụ {$service->name} tại {$siteName} được hỗ trợ kích hoạt nhanh qua Zalo {$zaloPhone}, bảo hành uy tín suốt thời gian sử dụng." }}</div>
            </div>

            <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-6">
                <h2 class="text-lg font-bold text-[#16202E] mb-3">
                    Quyền lợi khi mua tại {{ $siteName }}
                </h2>
                <ul class="space-y-3 text-sm text-[#16202E]/85">
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF] mt-2 shrink-0"></span>
                        <span>Bàn giao tài khoản hoặc nâng cấp chính chủ nhanh sau khi chốt qua Zalo.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF] mt-2 shrink-0"></span>
                        <span>Bảo hành rõ ràng theo đúng chính sách ghi trên từng gói (BHF / BH theo ngày).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF] mt-2 shrink-0"></span>
                        <span>Hỗ trợ kỹ thuật trực tiếp qua Zalo {{ $zaloPhone }}.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Related Services -->
        @if($relatedServices->isNotEmpty())
            <div class="mt-12 pt-10 border-t border-[#E3E8EF]">
                <h2 class="text-xl font-bold text-[#16202E] mb-4">
                    Dịch vụ cùng nhóm {{ $service->category?->name }}
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedServices as $related)
                        <x-service-card :service="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
