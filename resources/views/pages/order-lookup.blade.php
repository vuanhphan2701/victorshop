@extends('layouts.app')

@php
    $siteName = $settings['site_name'] ?? 'VictorShop';
    $zaloPhone = $settings['zalo_phone'] ?? '0901809114';
@endphp

@section('title', 'Tra cứu Đơn hàng & Bảo hành | ' . $siteName)
@section('meta_description', "Tra cứu đơn hàng và thời hạn bảo hành tại {$siteName} bằng Mã đơn hàng hoặc Số điện thoại Zalo.")

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-7 sm:py-9">
        <!-- Compact Search Box -->
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-5 sm:p-6 mb-6">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h1 class="text-xl sm:text-2xl font-bold text-[#16202E]">
                    Tra cứu Đơn hàng & Bảo hành
                </h1>
                <a
                    href="{{ route('home') }}#services"
                    class="text-xs font-semibold text-[#0068FF] hover:underline shrink-0"
                >
                    ← Trang chủ
                </a>
            </div>

            <form action="{{ route('orders.lookup') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                <input
                    id="order-lookup-input"
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    required
                    placeholder="Nhập Mã đơn (VD: VS260001) hoặc SĐT Zalo..."
                    class="flex-1 h-10 px-3.5 text-sm bg-white text-[#16202E] placeholder-[#16202E]/45 border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-medium"
                >
                <button
                    type="submit"
                    class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors cursor-pointer shrink-0"
                >
                    Tra cứu
                </button>
            </form>

            @if($errorMessage)
                <div class="mt-3 bg-white border border-red-300 text-red-700 text-xs px-3.5 py-2.5 rounded-[8px]">
                    {{ $errorMessage }}
                </div>
            @endif
        </div>

        <!-- Compact Results -->
        @if($query !== '' && !$errorMessage)
            @if($orders->isEmpty())
                <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 text-center">
                    <p class="text-sm font-semibold text-[#16202E]">
                        Không tìm thấy đơn hàng "{{ $query }}".
                    </p>
                    <p class="text-xs text-[#16202E]/70 mt-1">
                        Liên hệ Zalo <strong>{{ $zaloPhone }}</strong> để được kiểm tra trực tiếp.
                    </p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($orders as $order)
                        @php
                            $purchasedDate = $order->purchased_at ?? $order->created_at;
                            $expiresAt = $order->expires_at;
                            $isActiveWarranty = $order->isWarrantyActive();
                        @endphp
                        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 text-xs font-mono font-bold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                        {{ strtoupper($order->code) }}
                                    </span>
                                    <span class="text-base font-bold text-[#16202E]">
                                        {{ $order->service?->name }} — {{ $order->servicePlan?->name ?? 'Gói tiêu chuẩn' }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#16202E]/75">
                                    <span>Khách: <strong class="text-[#16202E]">{{ $order->customer_name }}</strong>@if(!empty($order->customer_zalo)) ({{ $order->masked_customer_zalo }})@endif</span>
                                    <span>Giá: <strong class="text-[#16202E]">{{ $order->formatted_price }}</strong></span>
                                    <span>Mua ngày: <strong class="text-[#16202E]">{{ $purchasedDate?->format('d/m/Y') }}</strong></span>
                                    @if($expiresAt)
                                        <span>Hết hạn: <strong class="text-[#16202E]">{{ $expiresAt->format('d/m/Y') }}</strong></span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                                    <span class="px-2.5 py-1 text-xs font-semibold text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                        Đã hủy
                                    </span>
                                @elseif($order->no_warranty)
                                    <span class="px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-300 rounded-[6px]">
                                        Không bảo hành
                                    </span>
                                @elseif($isActiveWarranty)
                                    <span class="px-2.5 py-1 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#0068FF] rounded-[6px]">
                                        Đang trong hạn bảo hành
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold text-[#16202E]/70 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                        Hết hạn
                                    </span>
                                @endif

                                <a
                                    href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $zaloPhone) ?: '0901809114' }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="h-8 px-3 inline-flex items-center text-xs font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[6px]"
                                >
                                    Hỗ trợ Zalo
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@endsection
