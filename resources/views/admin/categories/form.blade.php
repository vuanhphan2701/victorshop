@extends('admin.layouts.app')

@php
    $isEdit = $category->exists;
@endphp

@section('title', $isEdit ? 'Sửa nhóm dịch vụ' : 'Thêm nhóm dịch vụ')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại danh sách nhóm
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $isEdit ? 'Sửa nhóm: ' . $category->name : 'Thêm nhóm dịch vụ mới' }}
            </h1>
        </div>

        <form
            action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
            method="POST"
            class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-4"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-medium text-[#16202E] mb-1">Tên nhóm dịch vụ *</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-[#16202E] mb-1">Đường dẫn (Slug - để trống tự sinh theo tên)</label>
                <input
                    id="slug"
                    type="text"
                    name="slug"
                    value="{{ old('slug', $category->slug) }}"
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none font-mono"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="icon" class="block text-sm font-medium text-[#16202E] mb-1">Mã Icon (tùy chọn)</label>
                    <input
                        id="icon"
                        type="text"
                        name="icon"
                        value="{{ old('icon', $category->icon) }}"
                        placeholder="vd: cpu, film, code..."
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-[#16202E] mb-1">Thứ tự hiển thị</label>
                    <input
                        id="sort_order"
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-[#16202E] cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                        class="rounded border-[#E3E8EF] text-[#0068FF]"
                    >
                    <span>Hiển thị nhóm dịch vụ này ngoài trang chủ</span>
                </label>
            </div>

            <div class="pt-4 border-t border-[#E3E8EF] flex items-center gap-3">
                <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                    {{ $isEdit ? 'Lưu thay đổi' : 'Tạo nhóm dịch vụ' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="h-10 px-4 inline-flex items-center text-sm font-medium text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px]">
                    Hủy
                </a>
            </div>
        </form>
    </div>
@endsection
