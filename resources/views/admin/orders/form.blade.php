@extends('admin.layouts.app')

@php
    $isEdit = $order->exists;
    $defaultPurchasedAt = ($order->purchased_at ?? $order->created_at ?? now())->format('Y-m-d');
    $defaultExpiresAt = ($order->expires_at ?? ($order->purchased_at ?? now())->copy()->addMonth())->format('Y-m-d');
@endphp

@section('title', $isEdit ? 'Sửa đơn hàng ' . $order->code : 'Nhập mã đơn & người mua mới')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại danh sách đơn hàng
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $isEdit ? 'Cập nhật mã đơn: ' . $order->code : 'Nhập thủ công Mã đơn & Người đã mua' }}
            </h1>
        </div>

        <form
            action="{{ $isEdit ? route('admin.orders.update', $order) : route('admin.orders.store') }}"
            method="POST"
            class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-sm font-medium text-[#16202E] mb-1">Mã đơn (trống = tự sinh)</label>
                    <input
                        id="code"
                        type="text"
                        name="code"
                        value="{{ old('code', $order->code) }}"
                        placeholder="VD: VS260001"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-mono font-bold text-[#0068FF]"
                    >
                </div>

                <div>
                    <label for="customer_name" class="block text-sm font-medium text-[#16202E] mb-1">Người đã mua *</label>
                    <input
                        id="customer_name"
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name', $order->customer_name) }}"
                        required
                        placeholder="Tên khách / Nick Zalo"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="customer_zalo" class="block text-sm font-medium text-[#16202E] mb-1">Số điện thoại / Zalo khách *</label>
                    <input
                        id="customer_zalo"
                        type="text"
                        name="customer_zalo"
                        value="{{ old('customer_zalo', $order->customer_zalo) }}"
                        required
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="service_id" class="block text-sm font-medium text-[#16202E] mb-1">Dịch vụ *</label>
                    <select
                        id="service_id"
                        name="service_id"
                        required
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                        <option value="">-- Chọn dịch vụ --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ (int) old('service_id', $order->service_id) === $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="service_plan_id" class="block text-sm font-medium text-[#16202E] mb-1">Gói đã mua</label>
                    <select
                        id="service_plan_id"
                        name="service_plan_id"
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                        <option value="">-- Không chọn / Tự do --</option>
                        @foreach($services as $service)
                            @foreach($service->plans as $plan)
                                <option
                                    value="{{ $plan->id }}"
                                    data-service-id="{{ $service->id }}"
                                    {{ (int) old('service_plan_id', $order->service_plan_id) === $plan->id ? 'selected' : '' }}
                                >
                                    {{ $service->name }} — {{ $plan->name }} ({{ $plan->formatted_primary_price }})
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="purchased_at" class="block text-sm font-medium text-[#16202E] mb-1">Thời gian đã mua *</label>
                    <input
                        id="purchased_at"
                        type="date"
                        name="purchased_at"
                        value="{{ old('purchased_at', $defaultPurchasedAt) }}"
                        required
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="expires_at" class="block text-sm font-medium text-[#16202E] mb-1">Thời hạn *</label>
                    <input
                        id="expires_at"
                        type="date"
                        name="expires_at"
                        value="{{ old('expires_at', $defaultExpiresAt) }}"
                        required
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="cost_price" class="block text-sm font-medium text-[#16202E] mb-1">Giá gốc (VNĐ)</label>
                    <input
                        id="cost_price"
                        type="number"
                        min="0"
                        step="1000"
                        name="cost_price"
                        value="{{ old('cost_price', $order->cost_price ?? 0) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold text-amber-700"
                    >
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-[#16202E] mb-1">Giá bán (VNĐ) *</label>
                    <input
                        id="price"
                        type="number"
                        min="0"
                        step="1000"
                        name="price"
                        value="{{ old('price', $order->price ?? 0) }}"
                        required
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-semibold text-[#0068FF]"
                    >
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-[#16202E] mb-1">Trạng thái *</label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                        @foreach($statuses as $stKey => $stLabel)
                            <option value="{{ $stKey }}" {{ old('status', $order->status ?? 'delivered') === $stKey ? 'selected' : '' }}>
                                {{ $stLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-[#16202E] mb-1">Ghi chú thủ công (Tài khoản bàn giao / Email khách / Bảo hành)</label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    placeholder="Ghi chú email nâng cấp của khách, mật khẩu bàn giao, ngày hết hạn hoặc lưu ý bảo hành..."
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('note', $order->note) }}</textarea>
            </div>

            @if(!$isEdit)
                <div>
                    <label class="inline-flex items-center gap-2 text-sm text-[#16202E] cursor-pointer">
                        <input type="checkbox" name="decrement_stock" value="1" checked>
                        <span>Tự động trừ 1 số lượng tồn kho của gói đã chọn (nếu gói có giới hạn số lượng)</span>
                    </label>
                </div>
            @endif

            <div class="pt-4 border-t border-[#E3E8EF] flex items-center gap-3">
                <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                    {{ $isEdit ? 'Lưu đơn hàng' : 'Lưu mã đơn & người mua' }}
                </button>
                <a href="{{ route('admin.orders.index') }}" class="h-10 px-4 inline-flex items-center text-sm font-medium text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px]">
                    Hủy
                </a>
            </div>
        </form>
    </div>
@endsection
