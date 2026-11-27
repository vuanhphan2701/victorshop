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
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-7 sm:py-9">
        <!-- Service Hero Banner with Integrated Navigation & Category Badge -->
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-5 sm:p-7 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-2.5 pb-4 mb-5 border-b border-[#E3E8EF]">
                <a
                    href="{{ route('home') }}#services"
                    class="inline-flex items-center gap-1.5 h-8 px-3 text-xs font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[8px] transition-colors"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    <span>Danh sách dịch vụ</span>
                </a>

                @if($service->category)
                    <a
                        href="{{ route('home', ['category' => $service->category->slug]) }}#services"
                        class="inline-flex items-center gap-1.5 h-8 px-3 text-xs font-semibold text-[#0068FF] bg-white border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px] transition-colors"
                    >
                        <span>Nhóm: {{ $service->category->name }}</span>
                    </a>
                @endif
            </div>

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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
                @foreach($plans as $plan)
                    <x-plan-card
                        :plan="$plan"
                        :service="$service"
                        :zaloPhone="$zaloPhone"
                    />
                @endforeach
            </div>
        @endif

        <!-- Quick Terminology & Warranty Glossary for normal users -->
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-4 sm:p-5 mb-10">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="text-xs sm:text-sm font-bold text-[#16202E] uppercase tracking-wider">
                    Giải thích nhanh các ký hiệu trên gói dịch vụ
                </h3>
                <a href="{{ route('orders.lookup') }}" class="text-xs font-semibold text-[#0068FF] hover:underline">
                    Đã mua hàng? Tra cứu thời hạn bảo hành tại đây →
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs text-[#16202E]/85">
                <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-3">
                    <span class="font-bold text-[#0068FF]">BHF (Bảo hành Full):</span>
                    <p class="mt-1 text-[#16202E]/75 leading-relaxed">
                        Bảo hành 1 đổi 1 trọn vẹn suốt toàn bộ thời gian của gói bạn đã đăng ký.
                    </p>
                </div>
                <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-3">
                    <span class="font-bold text-[#0068FF]">BH theo ngày / KBH:</span>
                    <p class="mt-1 text-[#16202E]/75 leading-relaxed">
                        <strong>BH X ngày</strong>: Bảo hành đúng số ngày ghi trên gói. <strong>BH Login / KBH</strong>: Bảo hành đăng nhập thành công lần đầu.
                    </p>
                </div>
                <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-3">
                    <span class="font-bold text-[#0068FF]">Nâng cấp Chính chủ:</span>
                    <p class="mt-1 text-[#16202E]/75 leading-relaxed">
                        Kích hoạt gói bản quyền trực tiếp trên tài khoản / Email cá nhân của bạn.
                    </p>
                </div>
                <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-3">
                    <span class="font-bold text-[#0068FF]">Gói Slot / Cấp sẵn:</span>
                    <p class="mt-1 text-[#16202E]/75 leading-relaxed">
                        Shop cấp sẵn tài khoản hoặc mời bạn tham gia vào nhóm (Team/Family/Workspace) bản quyền.
                    </p>
                </div>
            </div>
        </div>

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
