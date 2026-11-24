@extends('layouts.app')

@php
    $siteName = $settings['site_name'] ?? 'VictorShop';
    $zaloPhone = $settings['zalo_phone'] ?? '0901809114';
    $warrantyText = $settings['warranty_text'] ?? 'Bảo hành 1 đổi 1 hoặc hoàn tiền theo thời gian còn lại nếu phát sinh lỗi từ hệ thống.';
@endphp

@section('title', 'Chính sách bảo hành & Cam kết dịch vụ — ' . $siteName)
@section('meta_description', $warrantyText)

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
        <nav aria-label="Breadcrumb" class="text-sm text-[#16202E]/70 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#0068FF]">Trang chủ</a>
            <span class="mx-1.5">/</span>
            <span class="text-[#16202E] font-medium">Chính sách bảo hành</span>
        </nav>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#16202E] mb-4">
                Chính sách bảo hành & Hỗ trợ khách hàng
            </h1>

            <p class="text-base text-[#16202E]/85 leading-relaxed mb-6">
                {{ $warrantyText }}
            </p>

            <div class="space-y-6 text-sm sm:text-base text-[#16202E]/85 leading-relaxed">
                <div>
                    <h2 class="text-lg font-bold text-[#16202E] mb-2">
                        1. Phạm vi và thời hạn bảo hành
                    </h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>Tất cả các gói dịch vụ tại {{ $siteName }} đều được bảo hành suốt thời hạn khách hàng đăng ký (1 tháng, 3 tháng hoặc 12 tháng).</li>
                        <li>Thời gian bảo hành được tính từ thời điểm bàn giao tài khoản hoặc hoàn tất nâng cấp trên tài khoản của khách hàng.</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#16202E] mb-2">
                        2. Hình thức xử lý bảo hành
                    </h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>Khắc phục sự cố trực tiếp trên tài khoản đang sử dụng hoặc cấp đổi tài khoản mới tương đương (1 đổi 1).</li>
                        <li>Trường hợp dịch vụ ngừng cung cấp hoặc không thể khắc phục trong vòng 24 giờ, {{ $siteName }} hoàn lại tiền theo đúng số ngày chưa sử dụng.</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#16202E] mb-2">
                        3. Quy định sử dụng để được bảo hành
                    </h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li>Đối với gói Basic (dùng chung): Không tự ý thay đổi mật khẩu, email, thông tin thanh toán hoặc chia sẻ tài khoản cho nhiều người ngoài quy định của gói.</li>
                        <li>Đối với gói Pro / VIP: Tuân thủ điều khoản sử dụng của nhà phát hành phần mềm để tránh bị khóa do vi phạm chính sách.</li>
                    </ul>
                </div>

                <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[10px] p-5 mt-6">
                    <h2 class="text-base font-bold text-[#16202E] mb-1">
                        Kênh tiếp nhận bảo hành duy nhất
                    </h2>
                    <p class="text-sm text-[#16202E]/80 mb-4">
                        Khi cần hỗ trợ kỹ thuật hoặc bảo hành, vui lòng nhắn trực tiếp qua Zalo <strong>{{ $zaloPhone }}</strong> kèm tên dịch vụ hoặc số điện thoại mua hàng.
                    </p>
                    <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors cursor-pointer"
                        >
                            Liên hệ Zalo {{ $zaloPhone }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
