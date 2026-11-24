@extends('admin.layouts.app')

@section('title', 'Quản lý câu hỏi thường gặp (FAQ)')

@section('content')
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Câu hỏi thường gặp (FAQ)</h1>
            <p class="text-sm text-[#16202E]/70">Hiển thị tại mục FAQ ở cuối trang chủ.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
            + Thêm câu hỏi
        </a>
    </div>

    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Thứ tự</th>
                        <th class="py-3 px-4">Câu hỏi</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($faqs as $faq)
                        <tr>
                            <td class="py-3 px-4 font-medium">{{ $faq->sort_order }}</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#16202E]">{{ $faq->question }}</div>
                                <div class="text-xs text-[#16202E]/70 mt-0.5 line-clamp-2">{{ $faq->answer }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($faq->is_active)
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Đang hiện</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">Sửa</a>
                                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Xóa câu hỏi này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#16202E]/60">Chưa có câu hỏi thường gặp nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
