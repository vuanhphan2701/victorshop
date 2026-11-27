<footer class="bg-[#F5F7FA] border-t border-[#E3E8EF] mt-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Brand Info -->
            <div>
                <div class="inline-flex items-center gap-2.5 text-[#16202E] font-bold text-lg mb-3">
                    <img
                        src="{{ asset('logo.png') }}"
                        alt="{{ $siteName ?? 'VictorShop' }}"
                        class="w-8 h-8 rounded-[8px] object-cover border border-[#E3E8EF] shrink-0"
                    >
                    <span>{{ $siteName ?? 'VictorShop' }}</span>
                </div>
                <p class="text-sm text-[#16202E]/80 leading-relaxed">
                    Cung cấp tài khoản và gói dịch vụ số bản quyền cho cá nhân và doanh nghiệp tại Việt Nam. Giao dịch trực tiếp, bảo hành rõ ràng qua Zalo.
                </p>
            </div>

            <!-- Links & Policy -->
            <div>
                <h2 class="text-sm font-semibold text-[#16202E] uppercase tracking-wider mb-3">
                    Thông tin & Chính sách
                </h2>
                <ul class="space-y-2 text-sm text-[#16202E]/80">
                    <li>
                        <a href="{{ route('home') }}#services" class="hover:text-[#0068FF] transition-colors">
                            Danh sách gói dịch vụ
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('orders.lookup') }}" class="hover:text-[#0068FF] transition-colors font-medium text-[#16202E]">
                            Tra cứu đơn hàng & thời hạn bảo hành
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#how-to-buy" class="hover:text-[#0068FF] transition-colors">
                            Hướng dẫn mua hàng qua Zalo
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('policy') }}" class="hover:text-[#0068FF] transition-colors">
                            Chính sách bảo hành & hoàn tiền
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#faq" class="hover:text-[#0068FF] transition-colors">
                            Câu hỏi thường gặp (FAQ)
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Direct Zalo Contact -->
            <div>
                <h2 class="text-sm font-semibold text-[#16202E] uppercase tracking-wider mb-3">
                    Liên hệ mua hàng & Bảo hành
                </h2>
                <p class="text-sm text-[#16202E]/80 mb-2">
                    Zalo hỗ trợ trực tiếp: <strong class="text-[#16202E]">{{ $zaloPhone ?? '0901809114' }}</strong>
                </p>
                <p class="text-sm text-[#16202E]/75 mb-4">
                    Giờ làm việc: {{ \App\Models\Setting::getValue('contact_hours', '08:00 - 23:00 (Tất cả các ngày trong tuần)') }}
                </p>

                <form action="{{ route('go-zalo') }}" method="POST" data-go-zalo-form data-fallback-zalo="{{ $zaloPhone ?? '0901809114' }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-[#0068FF] bg-white border border-[#0068FF] rounded-[8px] hover:bg-[#0068FF] hover:text-white transition-colors cursor-pointer"
                    >
                        <span>Chat Zalo {{ $zaloPhone ?? '0901809114' }}</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="border-t border-[#E3E8EF] mt-8 pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-[#16202E]/70">
            <p>
                {{ $footerText ?? 'VictorShop là đơn vị bán dịch vụ độc lập, tên và nhãn hiệu thuộc về chủ sở hữu tương ứng.' }}
            </p>
            <p class="shrink-0">
                © {{ date('Y') }} {{ $siteName ?? 'VictorShop' }}.
            </p>
        </div>
    </div>
</footer>
