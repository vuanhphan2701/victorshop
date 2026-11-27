@extends('layouts.app')

@php
    $siteName = $settings['site_name'] ?? 'VictorShop';
    $zaloPhone = $settings['zalo_phone'] ?? '0901809114';
@endphp

@section('title', 'Tra cứu Đơn hàng & Thời hạn Bảo hành | ' . $siteName)
@section('meta_description', "Tra cứu thông tin đơn hàng, ngày mua và thời hạn bảo hành tài khoản tại {$siteName} bằng Mã đơn hàng hoặc Số điện thoại Zalo.")

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-7 sm:py-9">
        <!-- Search Box Card with Integrated Top Navigation -->
        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-5 sm:p-7 mb-8">
            <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-[#E3E8EF]">
                <a
                    href="{{ route('home') }}#services"
                    class="inline-flex items-center gap-1.5 h-8 px-3 text-xs font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[8px] transition-colors"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    <span>Quay lại trang chủ</span>
                </a>
                <span class="px-3 py-1 text-xs font-semibold text-[#0068FF] bg-white border border-[#E3E8EF] rounded-[8px]">
                    Hệ thống bảo hành điện tử
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-[#16202E]">
                Tra cứu Đơn hàng & Thời hạn Bảo hành
            </h1>
            <p class="text-sm sm:text-base text-[#16202E]/75 mt-2">
                Nhập <strong>Mã đơn hàng</strong> (ví dụ: <code>VS260001</code>) hoặc <strong>Số điện thoại Zalo</strong> bạn đã dùng để mua hàng nhằm kiểm tra ngày mua và thời hạn bảo hành còn lại.
            </p>

            <form action="{{ route('orders.lookup') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label for="order-lookup-input" class="sr-only">Mã đơn hàng hoặc Số điện thoại Zalo</label>
                    <input
                        id="order-lookup-input"
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        required
                        placeholder="Nhập Mã đơn (VD: VS260001) hoặc Số điện thoại Zalo..."
                        class="w-full h-11 px-4 text-sm bg-white text-[#16202E] placeholder-[#16202E]/45 border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-medium"
                    >
                </div>
                <button
                    type="submit"
                    class="h-11 px-6 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors cursor-pointer shrink-0"
                >
                    Kiểm tra bảo hành
                </button>
            </form>

            @if($errorMessage)
                <div class="mt-4 bg-white border border-red-300 text-red-700 text-sm px-4 py-3 rounded-[8px]">
                    {{ $errorMessage }}
                </div>
            @endif
        </div>

        <!-- Lookup Results -->
        @if($query !== '' && !$errorMessage)
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#16202E]">
                    Kết quả tra cứu cho "{{ $query }}" ({{ $orders->count() }} đơn hàng)
                </h2>
                <a href="{{ route('orders.lookup') }}" class="text-xs font-semibold text-[#0068FF] hover:underline">
                    Tra cứu mã khác
                </a>
            </div>

            @if($orders->isEmpty())
                <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-8 text-center">
                    <p class="text-base font-semibold text-[#16202E]">
                        Không tìm thấy đơn hàng nào khớp với mã hoặc số Zalo "{{ $query }}".
                    </p>
                    <p class="text-sm text-[#16202E]/70 mt-1.5 max-w-lg mx-auto">
                        Nếu bạn mới mua hàng hoặc dùng tên Zalo thay vì số điện thoại, vui lòng nhắn trực tiếp qua Zalo <strong>{{ $zaloPhone }}</strong> để nhân viên kiểm tra và gửi mã đơn cho bạn.
                    </p>
                    <div class="mt-5">
                        <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone }}" class="inline-block">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors cursor-pointer"
                            >
                                Nhắn Zalo {{ $zaloPhone }} hỗ trợ tra cứu
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        @php
                            $purchasedDate = $order->purchased_at ?? $order->created_at;
                            $expiresAt = $order->expires_at;
                            $isActiveWarranty = $order->isWarrantyActive();
                            $durationText = $order->servicePlan?->duration_label ?: ($order->duration_months . ' tháng');
                            $warrantyText = $order->servicePlan?->warranty_label ?: 'Bảo hành theo gói';
                        @endphp
                        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E3E8EF]">
                                <div class="flex items-center gap-3">
                                    <span class="px-3 py-1 text-xs font-mono font-bold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                        Mã đơn: {{ $order->code }}
                                    </span>
                                    <span class="text-xs text-[#16202E]/70">
                                        Ngày mua: <strong class="text-[#16202E]">{{ $purchasedDate?->format('d/m/Y H:i') }}</strong>
                                    </span>
                                </div>

                                <div>
                                    @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                                        <span class="px-2.5 py-1 text-xs font-semibold text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                            Đơn đã hủy
                                        </span>
                                    @elseif($isActiveWarranty)
                                        <span class="px-2.5 py-1 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#0068FF] rounded-[6px]">
                                            Đang trong hạn bảo hành
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold text-[#16202E]/70 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                            Đã hết thời hạn gói
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 text-sm">
                                <div>
                                    <div class="text-xs text-[#16202E]/60">Dịch vụ & Gói đã mua</div>
                                    <div class="font-bold text-[#16202E] mt-0.5">
                                        {{ $order->service?->name ?? 'Dịch vụ số' }}
                                    </div>
                                    <div class="text-xs text-[#0068FF] font-medium mt-0.5">
                                        {{ $order->servicePlan?->name ?? 'Gói tiêu chuẩn' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-[#16202E]/60">Khách hàng (Đã bảo mật)</div>
                                    <div class="font-semibold text-[#16202E] mt-0.5">
                                        {{ $order->masked_customer_name }}
                                    </div>
                                    <div class="text-xs text-[#16202E]/70 mt-0.5">
                                        Zalo: {{ $order->masked_customer_zalo }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-[#16202E]/60">Thời hạn & Chính sách</div>
                                    <div class="font-semibold text-[#16202E] mt-0.5">
                                        {{ $durationText }} ({{ $warrantyText }})
                                    </div>
                                    <div class="text-xs text-[#16202E]/70 mt-0.5">
                                        Giá thanh toán: <strong class="text-[#16202E]">{{ $order->formatted_price }}</strong>
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-[#16202E]/60">Hạn sử dụng dự kiến</div>
                                    <div class="font-semibold text-[#16202E] mt-0.5">
                                        @if($expiresAt)
                                            Đến {{ $expiresAt->format('d/m/Y') }}
                                        @else
                                            Theo thời hạn gói
                                        @endif
                                    </div>
                                    <div class="text-xs text-[#16202E]/70 mt-0.5">
                                        Trạng thái đơn: {{ $order->status_label }}
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-[#E3E8EF] flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="text-[#16202E]/70">
                                    Cần hỗ trợ bảo hành hoặc gia hạn đơn <strong>{{ $order->code }}</strong>?
                                </span>
                                <a
                                    href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $zaloPhone) ?: '0901809114' }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-semibold text-[#0068FF] hover:underline"
                                >
                                    Nhắn Zalo hỗ trợ bảo hành đơn {{ $order->code }} →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        <!-- Quick Guide on How Warranty Works -->
        <div class="mt-10 bg-white border border-[#E3E8EF] rounded-[12px] p-6">
            <h2 class="text-base font-bold text-[#16202E] mb-3">
                Hướng dẫn yêu cầu Bảo hành hoặc Gia hạn nhanh qua Zalo
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-[#16202E]/80">
                <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] p-4">
                    <div class="font-bold text-[#16202E] mb-1">1. Cung cấp Mã đơn</div>
                    <p class="text-xs leading-relaxed">
                        Khi tài khoản gặp sự cố, bạn chỉ cần nhắn <strong>Mã đơn hàng</strong> (VD: <code>VS260001</code>) kèm ảnh chụp màn hình lỗi qua Zalo <strong>{{ $zaloPhone }}</strong>.
                    </p>
                </div>
                <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] p-4">
                    <div class="font-bold text-[#16202E] mb-1">2. Xử lý 1 đổi 1 trong ngày</div>
                    <p class="text-xs leading-relaxed">
                        Nhân viên kỹ thuật sẽ kiểm tra và cấp đổi tài khoản mới hoặc khắc phục trực tiếp trong vòng 15 – 60 phút trong khung giờ làm việc.
                    </p>
                </div>
                <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] p-4">
                    <div class="font-bold text-[#16202E] mb-1">3. Hoàn tiền theo ngày còn lại</div>
                    <p class="text-xs leading-relaxed">
                        Nếu lỗi từ hệ thống không thể khắc phục hoặc đổi mới, {{ $siteName }} hoàn tiền minh bạch theo đúng số ngày sử dụng còn lại.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
