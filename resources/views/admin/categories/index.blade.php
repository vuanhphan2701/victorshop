@extends('admin.layouts.app')

@section('title', 'Quản lý nhóm dịch vụ')

@section('content')
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Nhóm dịch vụ</h1>
            <p class="text-sm text-[#16202E]/70">Quản lý các danh mục hiển thị trên thanh lọc trang chủ.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
            + Thêm nhóm mới
        </a>
    </div>

    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Thứ tự</th>
                        <th class="py-3 px-4">Tên nhóm</th>
                        <th class="py-3 px-4">Slug</th>
                        <th class="py-3 px-4">Số dịch vụ</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($categories as $category)
                        <tr>
                            <td class="py-3 px-4 font-medium">{{ $category->sort_order }}</td>
                            <td class="py-3 px-4 font-semibold text-[#16202E]">{{ $category->name }}</td>
                            <td class="py-3 px-4 text-[#16202E]/70 font-mono text-xs">{{ $category->slug }}</td>
                            <td class="py-3 px-4">{{ $category->services_count }}</td>
                            <td class="py-3 px-4">
                                @if($category->is_active)
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Đang hiện</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">Sửa</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Xóa nhóm dịch vụ này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#16202E]/60">Chưa có nhóm dịch vụ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
