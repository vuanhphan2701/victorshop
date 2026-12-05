@extends('admin.layouts.app')

@php
    $isEdit = $customer->exists;
@endphp

@section('title', $isEdit ? 'Sửa khách hàng: ' . $customer->name : 'Thêm khách hàng mới')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ $isEdit ? route('admin.customers.show', $customer) : route('admin.customers.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $isEdit ? 'Cập nhật khách hàng: ' . $customer->name : 'Thêm khách hàng mới' }}
            </h1>
        </div>

        <form
            action="{{ $isEdit ? route('admin.customers.update', $customer) : route('admin.customers.store') }}"
            method="POST"
            class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-5"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#16202E] mb-1">Tên khách hàng / Nick Zalo *</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $customer->name) }}"
                        required
                        placeholder="VD: Anh Minh, Hoài Linh..."
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="zalo_phone" class="block text-sm font-medium text-[#16202E] mb-1">Số điện thoại / Zalo</label>
                    <input
                        id="zalo_phone"
                        type="text"
                        name="zalo_phone"
                        value="{{ old('zalo_phone', $customer->zalo_phone) }}"
                        placeholder="Không bắt buộc"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-[#16202E] mb-1">Ghi chú riêng về khách hàng</label>
                <textarea
                    id="note"
                    name="note"
                    rows="3"
                    placeholder="VD: Email chính chủ hay dùng, khách quen, lưu ý liên hệ..."
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('note', $customer->note) }}</textarea>
            </div>

            <div class="pt-4 border-t border-[#E3E8EF] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                        {{ $isEdit ? 'Lưu thông tin khách hàng' : 'Tạo khách hàng' }}
                    </button>
                    <a href="{{ $isEdit ? route('admin.customers.show', $customer) : route('admin.customers.index') }}" class="h-10 px-4 inline-flex items-center text-sm font-medium text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px]">
                        Hủy
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
