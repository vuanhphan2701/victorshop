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
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="#so-ghi-nguoi-mua" class="inline-flex items-center h-9 px-3.5 text-xs font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px]">
                    Xuống sổ ghi người mua & mã đơn ↓
                </a>
                @if(config('app.storefront_enabled', false))
                    <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="inline-flex items-center h-9 px-3.5 text-xs font-semibold text-[#0068FF] bg-white border border-[#0068FF] rounded-[8px]">
                        Xem trang hiển thị thực tế ↗
                    </a>
                @endif
            </div>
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
                    <label for="badge" class="block text-sm font-medium text-[#16202E] mb-1">Nhãn nổi bật (vd: Sẵn hàng, Phổ biến)</label>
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
                    <label for="logo" class="block text-sm font-medium text-[#16202E] mb-1">Upload Logo dịch vụ (JPG, PNG, WEBP <= 2MB)</label>
                    <input
                        id="logo"
                        type="file"
                        name="logo"
                        accept=".jpg,.jpeg,.png,.webp"
                        data-image-preview-target="#service-logo-preview"
                        class="w-full text-xs text-[#16202E] file:mr-3 file:py-2 file:px-3 file:rounded-[6px] file:border file:border-[#E3E8EF] file:text-xs file:font-semibold file:bg-[#F5F7FA] file:text-[#16202E] hover:file:border-[#0068FF]"
                    >
                    <div class="mt-2 flex items-center gap-3">
                        <img
                            id="service-logo-preview"
                            src="{{ $isEdit && $service->logo_url ? $service->logo_url : '' }}"
                            alt="Logo"
                            class="w-10 h-10 rounded-[8px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1 {{ $isEdit && $service->logo_url ? '' : 'hidden' }}"
                        >
                        @if($isEdit && $service->logo_url)
                            <label class="inline-flex items-center gap-1.5 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1">
                                <span>Xóa logo hiện tại</span>
                            </label>
                        @endif
                    </div>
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
                    rows="4"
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

        <!-- 2. Quick Pricing, Stock & Image Editor for all packages of this service -->
        @if($isEdit)
            <form
                action="{{ route('admin.services.plans.update', $service) }}"
                method="POST"
                enctype="multipart/form-data"
                class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5"
            >
                @csrf
                @method('PUT')

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#E3E8EF]">
                    <div>
                        <h2 class="text-lg font-bold text-[#16202E]">
                            2. Quản lý các gói, Ảnh gói, Giá bán & Số lượng tồn kho (<span id="plans-count-badge">{{ $plans->count() }}</span> gói)
                        </h2>
                        <p class="text-xs text-[#16202E]/70 mt-0.5">
                            • <strong>Ảnh gói</strong>: Chọn file ảnh (JPG, PNG, WEBP) rồi bấm nút <strong>"Lưu toàn bộ gói & giá"</strong> màu xanh bên phải để lưu.
                            • <strong>Số lượng (Kho)</strong>: Để trống = <strong>∞</strong>; nhập <strong>0</strong> = <strong>Tạm hết</strong>.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 self-start">
                        <button
                            type="button"
                            id="add-new-plan-btn"
                            class="h-10 px-4 text-sm font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#0068FF] hover:bg-[#0068FF] hover:text-white rounded-[8px] transition-colors cursor-pointer"
                        >
                            + Thêm gói dịch vụ mới
                        </button>
                        <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                            Lưu toàn bộ gói & giá
                        </button>
                    </div>
                </div>

                <div id="plans-grid-container" data-next-index="{{ $plans->count() }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($plans as $idx => $plan)
                        @php
                            $featuresLines = is_array($plan->features) ? implode("\n", $plan->features) : '';
                            $previewImg = $plan->image_path ? asset('storage/' . ltrim($plan->image_path, '/')) : $service->logo_url;
                        @endphp
                        <div class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[10px] p-4 space-y-3 transition-all" data-plan-editor-card>
                            <input type="hidden" name="plans[{{ $idx }}][id]" value="{{ $plan->id }}">
                            <input type="hidden" name="plans[{{ $idx }}][tier]" value="{{ $plan->tier ?: 'pro' }}">
                            <input type="hidden" name="plans[{{ $idx }}][sort_order]" value="{{ $idx + 1 }}" data-plan-sort-order>

                            <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#E3E8EF]/80">
                                <div class="flex items-center gap-1.5">
                                    <span
                                        data-plan-drag-handle
                                        title="Kéo thả để đổi vị trí hiển thị"
                                        class="inline-flex items-center justify-center w-6 h-6 rounded-[6px] bg-white border border-[#E3E8EF] text-[#16202E]/60 hover:text-[#0068FF] hover:border-[#0068FF] cursor-grab active:cursor-grabbing select-none text-xs font-bold"
                                    >⋮⋮</span>
                                    <span class="text-xs font-bold text-[#0068FF]" data-plan-position-label>
                                        Loại gói #{{ $idx + 1 }}
                                    </span>
                                    <div class="inline-flex items-center gap-0.5 ml-1">
                                        <button type="button" data-move-plan-prev title="Đưa lên trước" class="w-5 h-5 inline-flex items-center justify-center rounded bg-white border border-[#E3E8EF] text-[10px] text-[#16202E]/70 hover:border-[#0068FF] hover:text-[#0068FF] cursor-pointer">◀</button>
                                        <button type="button" data-move-plan-next title="Đưa ra sau" class="w-5 h-5 inline-flex items-center justify-center rounded bg-white border border-[#E3E8EF] text-[10px] text-[#16202E]/70 hover:border-[#0068FF] hover:text-[#0068FF] cursor-pointer">▶</button>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <label class="inline-flex items-center gap-1 text-xs font-medium text-[#16202E] cursor-pointer">
                                        <input
                                            type="checkbox"
                                            name="plans[{{ $idx }}][is_active]"
                                            value="1"
                                            {{ $plan->is_active ? 'checked' : '' }}
                                        >
                                        <span>Hiện</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1 text-xs font-medium text-red-600 cursor-pointer">
                                        <input type="checkbox" name="plans[{{ $idx }}][delete]" value="1">
                                        <span>Xóa</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Plan Name -->
                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Tên loại gói dịch vụ *</label>
                                <input
                                    type="text"
                                    name="plans[{{ $idx }}][name]"
                                    value="{{ $plan->name }}"
                                    required
                                    placeholder="VD: Adobe All Apps 7 ngày, ChatGPT Plus 1 tháng..."
                                    class="w-full h-9 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold"
                                >
                            </div>

                            <!-- Plan Image Upload with instant preview -->
                            <div class="bg-white border border-[#E3E8EF] rounded-[8px] p-2.5">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block text-xs font-medium text-[#16202E]">
                                        Ảnh riêng của gói
                                    </label>
                                    <span class="text-[11px] font-medium {{ $plan->image_path ? 'text-[#0068FF]' : 'text-[#16202E]/50' }}">
                                        {{ $plan->image_path ? 'Đang dùng ảnh riêng' : 'Đang dùng logo ' . $service->name }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <img
                                        id="plan-img-preview-{{ $idx }}"
                                        src="{{ $previewImg ?: '' }}"
                                        alt="Ảnh gói"
                                        class="w-10 h-10 rounded-[6px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1 shrink-0 {{ $previewImg ? '' : 'hidden' }}"
                                    >
                                    <input
                                        type="file"
                                        name="plans[{{ $idx }}][image]"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        data-image-preview-target="#plan-img-preview-{{ $idx }}"
                                        class="w-full text-xs text-[#16202E] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-[6px] file:border file:border-[#E3E8EF] file:text-xs file:font-semibold file:bg-[#F5F7FA] file:text-[#16202E] hover:file:border-[#0068FF] cursor-pointer"
                                    >
                                </div>
                                @if($plan->image_path)
                                    <label class="inline-flex items-center gap-1.5 text-xs text-red-600 mt-1.5 cursor-pointer">
                                        <input type="checkbox" name="plans[{{ $idx }}][remove_image]" value="1">
                                        <span>Xóa ảnh riêng (dùng lại logo dịch vụ)</span>
                                    </label>
                                @endif
                            </div>

                            <!-- Price & Stock & Duration & Warranty -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Giá bán (VNĐ)</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1000"
                                        name="plans[{{ $idx }}][price_1m]"
                                        value="{{ $plan->primary_price }}"
                                        placeholder="Để trống = Liên hệ"
                                        class="w-full h-9 px-2.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold text-[#0068FF]"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Số lượng (Kho)</label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        name="plans[{{ $idx }}][stock]"
                                        value="{{ $plan->stock }}"
                                        placeholder="∞ (Trống)"
                                        class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Nhãn thời hạn (tùy chọn)</label>
                                    <input
                                        type="text"
                                        name="plans[{{ $idx }}][duration_label]"
                                        value="{{ $plan->duration_label }}"
                                        placeholder="VD: 7 ngày, 1 tháng, 1 năm..."
                                        class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-[#16202E] mb-1">Nhãn bảo hành (tùy chọn)</label>
                                    <input
                                        type="text"
                                        name="plans[{{ $idx }}][warranty_label]"
                                        value="{{ $plan->warranty_label }}"
                                        placeholder="VD: BHF, BH 3 ngày..."
                                        class="w-full h-9 px-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Ghi chú / Mô tả riêng của loại gói này</label>
                                <input
                                    type="text"
                                    name="plans[{{ $idx }}][description]"
                                    value="{{ $plan->description }}"
                                    placeholder="Ghi chú thêm cho gói này (nếu có)..."
                                    class="w-full h-9 px-3 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#16202E] mb-1">Chi tiết / Quyền lợi riêng (mỗi dòng 1 ý)</label>
                                <textarea
                                    name="plans[{{ $idx }}][features_text]"
                                    rows="2"
                                    placeholder="Mỗi dòng 1 quyền lợi hoặc lưu ý riêng của gói..."
                                    class="w-full p-2.5 text-xs bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                                >{{ $featuresLines }}</textarea>
                            </div>

                            <div class="pt-2 border-t border-[#E3E8EF] flex items-center justify-between text-xs">
                                <span class="text-[#16202E]/70">
                                    Đã ghi: <strong>{{ $plan->orders->count() }}</strong> người mua
                                </span>
                                <a href="#plan-buyers-{{ $plan->id }}" class="font-semibold text-[#0068FF] hover:underline">
                                    + Ghi người mua & mã đơn ↓
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-[#E3E8EF] flex items-center justify-between">
                    <span class="text-xs text-[#16202E]/60">
                        Mẹo: Sau khi chọn file ảnh cho gói, hãy bấm nút <strong>"Lưu toàn bộ gói & giá"</strong> để lưu lên máy chủ.
                    </span>
                    <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                        Lưu toàn bộ gói & giá
                    </button>
                </div>
            </form>

            <!-- 3. Per-Plan Manual Buyer Note & Order Code Manager -->
            <div id="so-ghi-nguoi-mua" class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-6">
                <div class="pb-3 border-b border-[#E3E8EF] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-[#16202E]">
                            3. Sổ ghi chú thủ công Người đã mua & Mã đơn theo từng gói
                        </h2>
                        <p class="text-xs text-[#16202E]/70 mt-0.5">
                            Ghi nhanh trực tiếp vào từng gói: <strong>Ai đã mua</strong>, <strong>Mã đơn</strong> (để trống hệ thống tự sinh mã như <code>VS260001</code>), <strong>Thời gian đã mua</strong> và <strong>Ghi chú tài khoản/bảo hành</strong>.
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.orders.index', ['service_id' => $service->id]) }}"
                        class="text-xs font-semibold text-[#0068FF] hover:underline self-start"
                    >
                        Xem tất cả đơn của {{ $service->name }} trong Quản lý Đơn hàng →
                    </a>
                </div>

                <div class="space-y-6">
                    @foreach($plans as $plan)
                        <div id="plan-buyers-{{ $plan->id }}" class="bg-[#F5F7FA] border border-[#E3E8EF] rounded-[10px] p-4 sm:p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2.5">
                                    <h3 class="text-base font-bold text-[#16202E]">
                                        {{ $plan->name }}
                                    </h3>
                                    <span class="text-sm font-semibold text-[#0068FF]">
                                        ({{ $plan->formatted_primary_price }})
                                    </span>
                                </div>

                                <div class="flex items-center gap-3 text-xs">
                                    <span class="px-2.5 py-1 bg-white border border-[#E3E8EF] rounded-[6px] font-medium text-[#16202E]">
                                        {{ $plan->stock_display }}
                                    </span>
                                    <span class="px-2.5 py-1 bg-white border border-[#E3E8EF] rounded-[6px] font-semibold text-[#0068FF]">
                                        Đã mua: {{ $plan->orders->count() }} đơn
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Manual Buyer Entry Form for this Plan -->
                            <form
                                action="{{ route('admin.services.plans.orders.store', [$service, $plan]) }}"
                                method="POST"
                                class="bg-white border border-[#E3E8EF] rounded-[8px] p-3.5 mb-4"
                            >
                                @csrf
                                <div class="text-xs font-semibold text-[#16202E] mb-2.5">
                                    + Ghi chú thủ công người mua mới cho gói "{{ $plan->name }}"
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2.5">
                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Mã đơn (trống = tự sinh)</label>
                                        <input
                                            type="text"
                                            name="code"
                                            placeholder="VD: VS260001"
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none font-mono"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Người đã mua *</label>
                                        <input
                                            type="text"
                                            name="customer_name"
                                            required
                                            placeholder="Tên khách / Nick Zalo..."
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none font-semibold"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Số Zalo / SĐT</label>
                                        <input
                                            type="text"
                                            name="customer_zalo"
                                            placeholder="VD: 0901xxxxxx"
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Thời gian đã mua *</label>
                                        <input
                                            type="date"
                                            name="purchased_at"
                                            value="{{ now()->format('Y-m-d') }}"
                                            required
                                            class="w-full h-9 px-2 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Thời hạn</label>
                                        <input
                                            type="date"
                                            name="expires_at"
                                            value="{{ now()->addMonth()->format('Y-m-d') }}"
                                            class="w-full h-9 px-2 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Giá gốc (VNĐ)</label>
                                        <input
                                            type="number"
                                            min="0"
                                            step="1000"
                                            name="cost_price"
                                            value="0"
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none font-semibold text-amber-700"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Giá bán (VNĐ)</label>
                                        <input
                                            type="number"
                                            min="0"
                                            step="1000"
                                            name="price"
                                            value="{{ $plan->primary_price ?? 0 }}"
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none font-semibold text-[#0068FF]"
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-[#16202E]/80 mb-1">Ghi chú TK / Bảo hành</label>
                                        <input
                                            type="text"
                                            name="note"
                                            placeholder="Email nâng cấp, pass..."
                                            class="w-full h-9 px-2.5 text-xs bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                                        >
                                    </div>
                                </div>

                                <div class="mt-2.5 flex items-center justify-end">
                                    <button
                                        type="submit"
                                        class="h-8 px-4 text-xs font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[6px] cursor-pointer"
                                    >
                                        + Lưu người mua & mã đơn
                                    </button>
                                </div>
                            </form>

                            <!-- Buyers & Order Codes History Table for this Plan -->
                            @if($plan->orders->isEmpty())
                                <p class="text-xs text-[#16202E]/60 text-center py-2">
                                    Chưa có ghi chú người mua nào cho gói này.
                                </p>
                            @else
                                <div class="bg-white border border-[#E3E8EF] rounded-[8px] overflow-x-auto">
                                    <table class="w-full text-xs text-left">
                                        <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-[#16202E]/70 uppercase">
                                            <tr>
                                                <th class="py-2 px-3">Mã đơn</th>
                                                <th class="py-2 px-3">Người đã mua</th>
                                                <th class="py-2 px-3">Số Zalo / Liên hệ</th>
                                                <th class="py-2 px-3">Thời gian đã mua</th>
                                                <th class="py-2 px-3">Thời hạn</th>
                                                <th class="py-2 px-3">Giá gốc / Bán / Lãi</th>
                                                <th class="py-2 px-3">Ghi chú thủ công</th>
                                                <th class="py-2 px-3 text-right">Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#E3E8EF]">
                                            @foreach($plan->orders as $planOrder)
                                                <tr>
                                                    <td class="py-2.5 px-3 font-mono font-bold text-[#0068FF] whitespace-nowrap">
                                                        {{ $planOrder->code }}
                                                    </td>
                                                    <td class="py-2.5 px-3 font-semibold text-[#16202E]">
                                                        {{ $planOrder->customer_name }}
                                                    </td>
                                                    <td class="py-2.5 px-3 text-[#16202E]/80">
                                                        {{ $planOrder->customer_zalo }}
                                                    </td>
                                                    <td class="py-2.5 px-3 text-[#16202E]/80 whitespace-nowrap">
                                                        {{ ($planOrder->purchased_at ?? $planOrder->created_at)?->format('d/m/Y') }}
                                                    </td>
                                                    <td class="py-2.5 px-3 text-[#16202E]/80 whitespace-nowrap">
                                                        {{ $planOrder->expires_at ? $planOrder->expires_at->format('d/m/Y') : '—' }}
                                                    </td>
                                                    <td class="py-2.5 px-3 whitespace-nowrap">
                                                        <div class="text-[11px] text-amber-700">Gốc: {{ $planOrder->formatted_cost_price }}</div>
                                                        <div class="font-semibold text-[#0068FF]">Bán: {{ $planOrder->formatted_price }}</div>
                                                        <div class="text-[11px] font-semibold {{ $planOrder->profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                                            Lãi: {{ $planOrder->formatted_profit }}
                                                        </div>
                                                    </td>
                                                    <td class="py-2.5 px-3 text-[#16202E]/80 max-w-xs">
                                                        {{ $planOrder->note ?: '—' }}
                                                    </td>
                                                    <td class="py-2.5 px-3 text-right whitespace-nowrap space-x-2">
                                                        <a href="{{ route('admin.orders.edit', $planOrder) }}" class="font-semibold text-[#0068FF] hover:underline">
                                                            Sửa
                                                        </a>
                                                        <form action="{{ route('admin.orders.destroy', $planOrder) }}" method="POST" class="inline" onsubmit="return confirm('Xóa mã đơn {{ $planOrder->code }}?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="font-semibold text-red-600 hover:underline cursor-pointer">
                                                                Xóa
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
