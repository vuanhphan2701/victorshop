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
            @if(request()->filled('customer_id'))
                <input type="hidden" name="back_to_customer" value="1">
            @endif

            @if(isset($customers) && $customers->isNotEmpty())
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-[#16202E] mb-1">Chọn khách hàng cũ (bỏ trống nếu nhập khách mới)</label>
                    <select
                        id="customer_id"
                        name="customer_id"
                        class="w-full h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
                    >
                        <option value="">-- Khách hàng mới / Tự nhập bên dưới --</option>
                        @foreach($customers as $c)
                            <option
                                value="{{ $c->id }}"
                                data-customer-name="{{ $c->name }}"
                                data-customer-zalo="{{ $c->zalo_phone ?? '' }}"
                                {{ (int) old('customer_id', $order->customer_id) === $c->id ? 'selected' : '' }}
                            >
                                {{ $c->name }}@if($c->zalo_phone) ({{ $c->zalo_phone }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>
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
                    <label for="customer_zalo" class="block text-sm font-medium text-[#16202E] mb-1">Số điện thoại / Zalo khách</label>
                    <input
                        id="customer_zalo"
                        type="text"
                        name="customer_zalo"
                        value="{{ old('customer_zalo', $order->customer_zalo) }}"
                        placeholder="Không bắt buộc"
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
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
                        min="{{ old('purchased_at', $defaultPurchasedAt) }}"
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
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                <div>
                    <label for="source" class="block text-sm font-medium text-[#16202E] mb-1">Nguồn nhập</label>
                    <select
                        id="source"
                        name="source"
                        class="w-full h-10 px-3 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                        <option value="">-- Chưa chọn nguồn --</option>
                        @foreach($sources as $srcKey => $srcLabel)
                            <option value="{{ $srcKey }}" {{ old('source', $order->source) === $srcKey ? 'selected' : '' }}>
                                {{ $srcLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="h-10 flex items-center">
                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[#16202E] cursor-pointer select-none px-3.5 h-10 w-full bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px]">
                        <input
                            type="checkbox"
                            name="no_warranty"
                            value="1"
                            {{ old('no_warranty', $order->no_warranty ?? false) ? 'checked' : '' }}
                            class="rounded border-[#E3E8EF] text-[#0068FF]"
                        >
                        <span>Không bảo hành</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-[#16202E] mb-1">Ghi chú thủ công</label>
                <textarea
                    id="note"
                    name="note"
                    rows="4"
                    placeholder="Ghi chú email nâng cấp của khách, mật khẩu bàn giao, ngày hết hạn hoặc lưu ý bảo hành..."
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('note', $order->note) }}</textarea>
            </div>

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

    <script>
        (function () {
            const customerSelect = document.getElementById('customer_id');
            const customerNameInput = document.getElementById('customer_name');
            const customerZaloInput = document.getElementById('customer_zalo');
            const serviceSelect = document.getElementById('service_id');
            const planSelect = document.getElementById('service_plan_id');
            const purchasedInput = document.getElementById('purchased_at');
            const expiresInput = document.getElementById('expires_at');

            if (customerSelect && customerNameInput && customerZaloInput) {
                customerSelect.addEventListener('change', function () {
                    const selectedOption = customerSelect.options[customerSelect.selectedIndex];
                    if (selectedOption && selectedOption.value) {
                        customerNameInput.value = selectedOption.getAttribute('data-customer-name') || '';
                        customerZaloInput.value = selectedOption.getAttribute('data-customer-zalo') || '';
                    }
                });
            }

            if (serviceSelect && planSelect) {
                const allPlanOptions = Array.from(planSelect.querySelectorAll('option[data-service-id]'));

                function filterPlansByService() {
                    const selectedServiceId = serviceSelect.value;
                    const currentPlanId = planSelect.value;
                    let currentStillValid = false;

                    // Remove all plan options except the first placeholder
                    while (planSelect.options.length > 1) {
                        planSelect.remove(1);
                    }

                    if (selectedServiceId) {
                        allPlanOptions.forEach(function (opt) {
                            if (opt.getAttribute('data-service-id') === selectedServiceId) {
                                planSelect.appendChild(opt);
                                if (opt.value === currentPlanId) {
                                    currentStillValid = true;
                                }
                            }
                        });
                    }

                    planSelect.value = currentStillValid ? currentPlanId : '';
                }

                filterPlansByService();
                serviceSelect.addEventListener('change', filterPlansByService);
            }

            if (purchasedInput && expiresInput) {
                function syncMinExpiryDate() {
                    if (purchasedInput.value) {
                        expiresInput.min = purchasedInput.value;
                        if (expiresInput.value && expiresInput.value < purchasedInput.value) {
                            expiresInput.value = purchasedInput.value;
                            expiresInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }
                }

                purchasedInput.addEventListener('change', syncMinExpiryDate);
            }
        })();
    </script>
@endsection
