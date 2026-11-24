@extends('admin.layouts.app')

@php
    $isEdit = $faq->exists;
@endphp

@section('title', $isEdit ? 'Sửa câu hỏi FAQ' : 'Thêm câu hỏi FAQ')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('admin.faqs.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại danh sách FAQ
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $isEdit ? 'Sửa câu hỏi thường gặp' : 'Thêm câu hỏi thường gặp mới' }}
            </h1>
        </div>

        <form
            action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
            method="POST"
            class="bg-white border border-[#E3E8EF] rounded-[12px] p-6 space-y-4"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="question" class="block text-sm font-medium text-[#16202E] mb-1">Câu hỏi *</label>
                <input
                    id="question"
                    type="text"
                    name="question"
                    value="{{ old('question', $faq->question) }}"
                    required
                    class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >
            </div>

            <div>
                <label for="answer" class="block text-sm font-medium text-[#16202E] mb-1">Câu trả lời *</label>
                <textarea
                    id="answer"
                    name="answer"
                    rows="4"
                    required
                    class="w-full p-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                >{{ old('answer', $faq->answer) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-[#16202E] mb-1">Thứ tự hiển thị</label>
                    <input
                        id="sort_order"
                        type="number"
                        min="0"
                        name="sort_order"
                        value="{{ old('sort_order', $faq->sort_order ?? 0) }}"
                        class="w-full h-10 px-3.5 text-sm bg-white border border-[#E3E8EF] rounded-[8px] focus:border-[#0068FF] focus:outline-none"
                    >
                </div>

                <div class="pt-5">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-[#16202E] cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}
                        >
                        <span>Hiển thị câu hỏi này</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E3E8EF] flex items-center gap-3">
                <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                    {{ $isEdit ? 'Lưu thay đổi' : 'Thêm câu hỏi' }}
                </button>
                <a href="{{ route('admin.faqs.index') }}" class="h-10 px-4 inline-flex items-center text-sm font-medium text-[#16202E] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px]">
                    Hủy
                </a>
            </div>
        </form>
    </div>
@endsection
