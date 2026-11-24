@extends('admin.layouts.app')

@section('title', 'Cài đặt hệ thống')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-[#16202E]">Cài đặt website & Số Zalo</h1>
            <p class="text-sm text-[#16202E]/70">Thay đổi số điện thoại nhận tin nhắn Zalo, tiêu đề trang chủ và nội dung cam kết bảo hành.</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="site_name" class="block text-sm font-medium text-[#16202E] mb-1">Tên thương hiệu / Website *</label>
                    <input
                        id="site_name"
                        type="text"
                        name="site_name"
                        value="{{ old('site_name', $settings['site_name'] ?? 'VictorShop') }}"
                        required
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="zalo_phone" class="block text-sm font-medium text-[#16202E] mb-1">Số điện thoại Zalo nhận đơn *</label>
                    <input
                        id="zalo_phone"
                        type="text"
                        name="zalo_phone"
                        value="{{ old('zalo_phone', $settings['zalo_phone'] ?? '0901809114') }}"
                        required
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold text-[#0068FF]"
                    >
                </div>
            </div>

            <div>
                <label for="contact_hours" class="block text-sm font-medium text-[#16202E] mb-1">Khung giờ hỗ trợ</label>
                <input
                    id="contact_hours"
                    type="text"
                    name="contact_hours"
                    value="{{ old('contact_hours', $settings['contact_hours'] ?? '08:00 - 23:00 (Tất cả các ngày trong tuần)') }}"
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="hero_title" class="block text-sm font-medium text-[#16202E] mb-1">Tiêu đề chính trang chủ (Hero Title) *</label>
                <input
                    id="hero_title"
                    type="text"
                    name="hero_title"
                    value="{{ old('hero_title', $settings['hero_title'] ?? '') }}"
                    required
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="hero_subtitle" class="block text-sm font-medium text-[#16202E] mb-1">Mô tả ngắn trang chủ (Hero Subtitle) *</label>
                <textarea
                    id="hero_subtitle"
                    name="hero_subtitle"
                    rows="2"
                    required
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="warranty_text" class="block text-sm font-medium text-[#16202E] mb-1">Nội dung cam kết bảo hành *</label>
                <textarea
                    id="warranty_text"
                    name="warranty_text"
                    rows="3"
                    required
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('warranty_text', $settings['warranty_text'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="footer_text" class="block text-sm font-medium text-[#16202E] mb-1">Khuyến cáo thương hiệu dưới Footer *</label>
                <textarea
                    id="footer_text"
                    name="footer_text"
                    rows="2"
                    required
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('footer_text', $settings['footer_text'] ?? 'VictorShop là đơn vị bán dịch vụ độc lập, tên và nhãn hiệu thuộc về chủ sở hữu tương ứng.') }}</textarea>
            </div>

            <div class="pt-4 border-t border-[#E3E8EF]">
                <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                    Lưu cấu hình
                </button>
            </div>
        </form>
    </div>
@endsection
