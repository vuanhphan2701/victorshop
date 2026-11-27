@php
    $cleanZaloPhone = preg_replace('/[^0-9]/', '', (string) ($zaloPhone ?? '0901809114')) ?: '0901809114';
    $defaultZaloUrl = 'https://zalo.me/' . $cleanZaloPhone;
    $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=8&data=' . urlencode($defaultZaloUrl);
@endphp

<!-- Zalo Checkout & Copy Message Confirmation Modal -->
<div
    id="vs-zalo-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="vs-zalo-modal-title"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#16202E]/60"
>
    <div class="bg-white border border-[#E3E8EF] rounded-[12px] max-w-lg w-full p-5 sm:p-6 relative">
        <!-- Modal Header -->
        <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-[#E3E8EF]">
            <div>
                <span class="px-2 py-0.5 text-[11px] font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                    Đã ghi nhận yêu cầu
                </span>
                <h2 id="vs-zalo-modal-title" class="text-lg font-bold text-[#16202E] mt-1">
                    Gửi tin nhắn mua hàng qua Zalo
                </h2>
            </div>
            <button
                type="button"
                data-close-zalo-modal
                aria-label="Đóng hộp thoại"
                class="w-8 h-8 rounded-[8px] border border-[#E3E8EF] bg-[#F5F7FA] text-[#16202E] hover:border-[#0068FF] hover:text-[#0068FF] inline-flex items-center justify-center text-sm font-bold cursor-pointer"
            >
                ✕
            </button>
        </div>

        <!-- Step 1: Pre-filled Message + Copy Button -->
        <div class="mt-4">
            <div class="flex items-center justify-between mb-1.5">
                <label for="vs-zalo-modal-message" class="text-xs font-semibold text-[#16202E]">
                    1. Nội dung gói bạn chọn (Đã tự động sao chép):
                </label>
                <span id="vs-zalo-copy-status" class="text-xs font-semibold text-[#0068FF]">
                    Đã chép vào bộ nhớ tạm
                </span>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <textarea
                    id="vs-zalo-modal-message"
                    rows="2"
                    readonly
                    class="w-full p-2.5 text-xs sm:text-sm text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:outline-none font-medium resize-none"
                >Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.</textarea>

                <button
                    type="button"
                    id="vs-zalo-copy-btn"
                    class="h-10 sm:h-auto px-4 text-xs font-semibold text-[#0068FF] bg-white border border-[#0068FF] hover:bg-[#0068FF] hover:text-white rounded-[8px] transition-colors cursor-pointer shrink-0"
                >
                    Sao chép lại
                </button>
            </div>
            <p class="text-[11px] text-[#16202E]/65 mt-1">
                Khi cửa sổ chat Zalo mở ra, bạn chỉ cần <strong>Dán (Ctrl + V)</strong> nội dung trên và gửi cho nhân viên hỗ trợ.
            </p>
        </div>

        <!-- Step 2: Open Zalo App/Web OR Scan QR on Phone -->
        <div class="mt-4 pt-4 border-t border-[#E3E8EF] grid grid-cols-1 sm:grid-cols-5 gap-4 items-center">
            <div class="sm:col-span-3 space-y-2.5">
                <div class="text-xs font-semibold text-[#16202E]">
                    2. Mở khung chat Zalo VictorShop:
                </div>
                <p class="text-xs text-[#16202E]/75 leading-relaxed">
                    Bấm nút bên dưới để mở Zalo trên thiết bị này, hoặc dùng điện thoại quét <strong>Mã QR Zalo</strong> bên cạnh (rất tiện nếu máy tính của bạn chưa đăng nhập Zalo).
                </p>
                <div class="text-xs text-[#16202E]">
                    Số Zalo trực tiếp: <strong id="vs-zalo-modal-phone" class="text-[#0068FF] font-mono text-sm">{{ $cleanZaloPhone }}</strong>
                </div>

                <div class="pt-1 flex flex-wrap items-center gap-2">
                    <a
                        id="vs-zalo-open-link"
                        href="{{ $defaultZaloUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] transition-colors"
                    >
                        Mở chat Zalo ngay ↗
                    </a>
                    <button
                        type="button"
                        data-close-zalo-modal
                        class="inline-flex items-center justify-center h-10 px-3.5 text-xs font-semibold text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px] cursor-pointer"
                    >
                        Đóng
                    </button>
                </div>
            </div>

            <!-- QR Code Box for Desktop Users -->
            <div class="sm:col-span-2 flex flex-col items-center justify-center bg-[#F5F7FA] border border-[#E3E8EF] rounded-[10px] p-3 text-center">
                <img
                    id="vs-zalo-qr-img"
                    src="{{ $qrImageUrl }}"
                    alt="Mã QR Zalo {{ $cleanZaloPhone }}"
                    width="128"
                    height="128"
                    loading="lazy"
                    class="w-28 h-28 rounded-[8px] bg-white border border-[#E3E8EF] p-1 object-contain"
                >
                <span class="text-[11px] font-medium text-[#16202E]/75 mt-1.5">
                    Quét QR bằng điện thoại
                </span>
            </div>
        </div>
    </div>
</div>
