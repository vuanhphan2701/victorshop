@extends('admin.layouts.app')

@php
    $isEdit = $service->exists;
@endphp

@section('title', $isEdit ? 'Sửa dịch vụ & giá: ' . $service->name : 'Thêm dịch vụ mới')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.services.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại danh sách dịch vụ
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $isEdit ? 'Chỉnh sửa: ' . $service->name : 'Thêm dịch vụ mới' }}
            </h1>
        </div>

        @if($isEdit)
            <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="inline-flex items-center h-9 px-3.5 text-xs font-semibold text-[#0068FF] bg-white border border-[#0068FF] rounded-[8px]">
                Xem trang hiển thị thực tế ↗
            </a>
        @endif
    </div>

    <div class="space-y-8">
        <!-- 1. Service General Information Form -->
        <form
            action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <h2 class="text-lg font-bold text-[#16202E] pb-3 border-b border-[#E3E8EF]">
                1. Thông tin chung & Logo dịch vụ
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#16202E] mb-1">Tên dịch vụ *</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $service->name) }}"
                        required
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-[#16202E] mb-1">Nhóm dịch vụ *</label>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                        <option value="">-- Chọn nhóm --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) old('category_id', $service->category_id) === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-[#16202E] mb-1">Slug (để trống tự sinh)</label>
                    <input
                        id="slug"
                        type="text"
                        name="slug"
                        value="{{ old('slug', $service->slug) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-mono"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="badge" class="block text-sm font-medium text-[#16202E] mb-1">Nhãn nổi bật (vd: Phổ biến, Hot)</label>
                    <input
                        id="badge"
                        type="text"
                        name="badge"
                        value="{{ old('badge', $service->badge) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-[#16202E] mb-1">Thứ tự sắp xếp</label>
                    <input
                        id="sort_order"
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="logo" class="block text-sm font-medium text-[#16202E] mb-1">Upload Logo (JPG, PNG, WEBP, SVG <= 2MB)</label>
                    <input
                        id="logo"
                        type="file"
                        name="logo"
                        accept=".jpg,.jpeg,.png,.webp,.svg"
                        class="w-full text-xs text-[#16202E] file:mr-3 file:py-2 file:px-3 file:rounded-[6px] file:border file:border-[#E3E8EF] file:text-xs file:font-semibold file:bg-[#F5F7FA] file:text-[#16202E] hover:file:border-[#0068FF]"
                    >
                    @if($isEdit && $service->logo_url)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ $service->logo_url }}" alt="Logo" class="w-10 h-10 rounded-[8px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1">
                            <label class="inline-flex items-center gap-1.5 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1">
                                <span>Xóa logo hiện tại (dùng chữ cái đầu)</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-[#16202E] mb-1">Mô tả ngắn (hiển thị ở đầu trang chi tiết & thẻ SEO)</label>
                <input
                    id="short_description"
                    type="text"
                    name="short_description"
                    value="{{ old('short_description', $service->short_description) }}"
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-[#16202E] mb-1">Nội dung chi tiết dịch vụ</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-1">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#16202E] cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}
                        class="rounded border-[#E3E8EF] text-[#0068FF]"
                    >
                    <span>Đang mở bán (hiển thị ngoài web)</span>
                </label>

                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#16202E] cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        {{ old('is_featured', $service->is_featured ?? false) ? 'checked' : '' }}
                        class="rounded border-[#E3E8EF] text-[#0068FF]"
                    >
                    <span>Đánh dấu dịch vụ nổi bật</span>
                </label>
            </div>

            <div class="pt-4 border-t border-[#E3E8EF] flex items-center gap-3">
                <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                    {{ $isEdit ? 'Lưu thông tin dịch vụ' : 'Tạo dịch vụ & Tiếp tục nhập giá' }}
                </button>
            </div>
        </form>

        <!-- 2. Quick Pricing Editor for Basic / Pro / VIP (Only when editing an existing service) -->
        @if($isEdit)
            <form
                action="{{ route('admin.services.plans.update', $service) }}"
                method="POST"
                class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5"
            >
                @csrf
                @method('PUT')

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E3E8EF]">
                    <div>
                        <h2 class="text-lg font-bold text-[#16202E]">
                            2. Bảng giá nhanh các gói (Basic / Pro / VIP)
                        </h2>
                        <p class="text-xs text-[#16202E]/70">
                            Nhập giá bằng số VNĐ (vd: 99000). Nếu để trống ô giá, ngoài trang khách sẽ tự động hiển thị <strong>"Liên hệ"</strong>.
                        </p>
                    </div>
                    <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer self-start">
                        Lưu toàn bộ bảng giá
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    @foreach(\App\Models\ServicePlan::TIERS as $tierKey => $tierLabel)
                        @php
                            /** @var \App\Models\ServicePlan|null $plan */
                            $plan = $plansByTier->get($tierKey);
                            $featuresLines = is_array($plan?->features) ? implode("\n", $plan->features) : '';
                        @endphp
                        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[10px] p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#0068FF]">
                                    {{ $tierLabel }}
                                </span>
                                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-[#16202E] cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="plans[{{ $tierKey }}][is_active]"
                                        value="1"
                                        {{ old("plans.{$tierKey}.is_active", $plan?->is_active ?? true) ? 'checked' : '' }}
                                    >
                                    <span>Hiển thị gói</span>
                                </label>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Tên hiển thị gói *</label>
                                <input
                                    type="text"
                                    name="plans[{{ $tierKey }}][name]"
                                    value="{{ old("plans.{$tierKey}.name", $plan?->name ?? 'Gói ' . ucfirst($tierKey)) }}"
                                    required
                                    class="w-full h-9 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Mô tả ngắn gói</label>
                                <input
                                    type="text"
                                    name="plans[{{ $tierKey }}][description]"
                                    value="{{ old("plans.{$tierKey}.description", $plan?->description) }}"
                                    class="w-full h-9 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                >
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Giá 1 tháng</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1000"
                                        name="plans[{{ $tierKey }}][price_1m]"
                                        value="{{ old("plans.{$tierKey}.price_1m", $plan?->price_1m) }}"
                                        placeholder="Liên hệ"
                                        class="w-full h-9 px-2.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Giá 3 tháng</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1000"
                                        name="plans[{{ $tierKey }}][price_3m]"
                                        value="{{ old("plans.{$tierKey}.price_3m", $plan?->price_3m) }}"
                                        placeholder="Liên hệ"
                                        class="w-full h-9 px-2.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Giá 12 tháng</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1000"
                                        name="plans[{{ $tierKey }}][price_12m]"
                                        value="{{ old("plans.{$tierKey}.price_12m", $plan?->price_12m) }}"
                                        placeholder="Liên hệ"
                                        class="w-full h-9 px-2.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Quyền lợi gói (mỗi dòng 1 ý)</label>
                                <textarea
                                    name="plans[{{ $tierKey }}][features_text]"
                                    rows="4"
                                    class="w-full p-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                >{{ old("plans.{$tierKey}.features_text", $featuresLines) }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-[#E3E8EF] flex justify-end">
                    <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                        Lưu toàn bộ bảng giá
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
