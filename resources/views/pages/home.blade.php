@extends('layouts.app')

@php
    $siteName = $settings['site_name'] ?? 'VictorShop';
    $zaloPhone = $settings['zalo_phone'] ?? '0901809114';
    $heroTitle = $settings['hero_title'] ?? 'Tài khoản & phần mềm bản quyền giá tốt, bảo hành trọn thời hạn';
    $heroSubtitle = $settings['hero_subtitle'] ?? 'Cung cấp tài khoản AI, thiết kế, lập trình, văn phòng và giải trí. Nhắn Zalo nhận tài khoản ngay trong ngày, hỗ trợ 1 đổi 1 suốt thời gian sử dụng.';
    $warrantyText = $settings['warranty_text'] ?? 'Bảo hành 1 đổi 1 hoặc hoàn tiền theo thời gian còn lại nếu phát sinh lỗi từ hệ thống. Hỗ trợ kỹ thuật trực tiếp qua Zalo suốt quá trình sử dụng.';
@endphp

@section('title', $selectedCategory ? ($selectedCategory->name . ' — ' . $siteName) : ($siteName . ' — Tài khoản & Phần mềm bản quyền giá tốt'))
@section('meta_description', $heroSubtitle)

@section('content')
    <!-- 2. Hero Section -->
    <section class="bg-[#F5F7FA] border-b border-[#E3E8EF]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
            <div class="max-w-3xl">
                <h1 class="text-2xl sm:text-4xl font-bold text-[#16202E] leading-tight">
                    {{ $heroTitle }}
                </h1>
                <p class="mt-3 text-base text-[#16202E]/80 leading-relaxed">
                    {{ $heroSubtitle }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        href="#danh-sach-dich-vu"
                        class="inline-flex items-center justify-center h-11 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors"
                    >
                        Xem danh sách dịch vụ ({{ $totalActiveCount }})
                    </a>
                    <a
                        href="#cach-mua-hang"
                        class="inline-flex items-center justify-center h-11 px-5 text-sm font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF] rounded-[8px] transition-colors"
                    >
                        Cách mua hàng
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Category Filter Bar & Service Grid -->
    <section id="danh-sach-dich-vu" class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#16202E]">
                    @if($selectedCategory)
                        Nhóm: {{ $selectedCategory->name }}
                    @elseif($search !== '')
                        Kết quả tìm kiếm cho "{{ $search }}"
                    @else
                        Danh sách dịch vụ đang cung cấp
                    @endif
                </h2>
                <p class="text-sm text-[#16202E]/70 mt-0.5">
                    Hiển thị {{ $services->count() }} dịch vụ. Bấm vào từng dịch vụ để xem bảng gói Basic, Pro và VIP.
                </p>
            </div>

            @if($search !== '' || $activeCategorySlug !== '')
                <a
                    href="{{ route('home') }}#danh-sach-dich-vu"
                    class="inline-flex items-center text-sm font-medium text-[#0068FF] hover:underline shrink-0"
                >
                    Xóa bộ lọc
                </a>
            @endif
        </div>

        <!-- Horizontal Scrollable Category Chips -->
        <nav aria-label="Lọc theo nhóm dịch vụ" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-6 border-b border-[#E3E8EF]">
            <a
                href="{{ route('home', array_filter(['q' => $search])) }}#danh-sach-dich-vu"
                class="shrink-0 px-3.5 py-2 text-sm font-medium rounded-[8px] border transition-colors {{ $activeCategorySlug === '' ? 'bg-[#0068FF] text-white border-[#0068FF]' : 'bg-white text-[#16202E] border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF]' }}"
            >
                Tất cả ({{ $totalActiveCount }})
            </a>

            @foreach($categories as $category)
                @php
                    $isActiveChip = $activeCategorySlug === $category->slug;
                @endphp
                <a
                    href="{{ route('home', array_filter(['nhom' => $category->slug, 'q' => $search])) }}#danh-sach-dich-vu"
                    class="shrink-0 px-3.5 py-2 text-sm font-medium rounded-[8px] border transition-colors {{ $isActiveChip ? 'bg-[#0068FF] text-white border-[#0068FF]' : 'bg-white text-[#16202E] border-[#E3E8EF] hover:border-[#0068FF] hover:text-[#0068FF]' }}"
                >
                    {{ $category->name }} ({{ $category->active_services_count }})
                </a>
            @endforeach
        </nav>

        <!-- Service Grid: 2 columns on mobile, 3 on tablet, 4 on desktop -->
        @if($services->isEmpty())
            <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[12px] p-8 text-center">
                <p class="text-base font-semibold text-[#16202E]">
                    Không tìm thấy dịch vụ nào khớp với yêu cầu của bạn.
                </p>
                <p class="text-sm text-[#16202E]/75 mt-1">
                    Bạn có thể nhắn trực tiếp qua Zalo {{ $zaloPhone }} để hỏi gói dịch vụ bạn đang cần.
                </p>
                <div class="mt-4 flex items-center justify-center gap-3">
                    <a
                        href="{{ route('home') }}#danh-sach-dich-vu"
                        class="inline-flex items-center px-4 py-2 text-sm font-semibold text-[#16202E] bg-white border border-[#E3E8EF] rounded-[8px] hover:border-[#0068FF]"
                    >
                        Xem tất cả dịch vụ
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-4">
                @foreach($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- 4. How to Buy (3 Simple Steps) -->
    <section id="cach-mua-hang" class="bg-[#F5F7FA] border-y border-[#E3E8EF]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
            <h2 class="text-xl sm:text-2xl font-bold text-[#16202E]">
                Cách mua tài khoản tại {{ $siteName }}
            </h2>
            <p class="text-sm text-[#16202E]/75 mt-1">
                Không cần đăng ký tài khoản trên web. Giao dịch và bảo hành trực tiếp qua Zalo.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#0068FF] mb-1.5">
                        Bước 1
                    </div>
                    <h3 class="font-bold text-base text-[#16202E]">
                        Chọn dịch vụ & gói phù hợp
                    </h3>
                    <p class="text-sm text-[#16202E]/75 mt-1.5 leading-relaxed">
                        Xem thông tin chi tiết gói Basic, Pro hoặc VIP và chọn thời hạn sử dụng 1, 3 hoặc 12 tháng.
                    </p>
                </div>

                <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#0068FF] mb-1.5">
                        Bước 2
                    </div>
                    <h3 class="font-bold text-base text-[#16202E]">
                        Nhắn Zalo {{ $zaloPhone }}
                    </h3>
                    <p class="text-sm text-[#16202E]/75 mt-1.5 leading-relaxed">
                        Bấm nút "Mua qua Zalo", hệ thống tự động chép sẵn nội dung gói bạn chọn để gửi cho nhân viên hỗ trợ.
                    </p>
                </div>

                <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#0068FF] mb-1.5">
                        Bước 3
                    </div>
                    <h3 class="font-bold text-base text-[#16202E]">
                        Thanh toán & Nhận tài khoản
                    </h3>
                    <p class="text-sm text-[#16202E]/75 mt-1.5 leading-relaxed">
                        Chuyển khoản theo hướng dẫn trên Zalo và nhận tài khoản hoặc nâng cấp chính chủ ngay trong ngày.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Warranty & Commitment -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 sm:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <h2 class="text-xl font-bold text-[#16202E]">
                        Cam kết & Chính sách bảo hành rõ ràng
                    </h2>
                    <p class="text-sm text-[#16202E]/80 mt-2 leading-relaxed">
                        {{ $warrantyText }}
                    </p>
                    <ul class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#16202E]/85">
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF]"></span>
                            <span>Bảo hành đúng số tháng đã đăng ký</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF]"></span>
                            <span>Lỗi hệ thống 1 đổi 1 hoặc hoàn tiền theo ngày còn lại</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF]"></span>
                            <span>Hỗ trợ cài đặt & đăng nhập từ xa khi cần</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#0068FF]"></span>
                            <span>Liên hệ trực tiếp Zalo {{ $zaloPhone }}</span>
                        </li>
                    </ul>
                </div>

                <div class="shrink-0">
                    <a
                        href="{{ route('policy') }}"
                        class="inline-flex items-center justify-center h-11 px-5 text-sm font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px] transition-colors"
                    >
                        Xem chi tiết bảo hành
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Frequently Asked Questions -->
    @if($faqs->isNotEmpty())
        <section id="cau-hoi-thuong-gap" class="max-w-6xl mx-auto px-4 sm:px-6 pt-12">
            <h2 class="text-xl sm:text-2xl font-bold text-[#16202E] mb-4">
                Câu hỏi thường gặp
            </h2>
            <div class="space-y-3">
                @foreach($faqs as $faq)
                    <x-faq-item :faq="$faq" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
