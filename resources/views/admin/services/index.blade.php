@extends('admin.layouts.app')

@section('title', 'Quản lý dịch vụ & bảng giá')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Dịch vụ & Bảng giá</h1>
            <p class="text-sm text-[#16202E]/70">Bấm "Sửa & Giá" ở từng dịch vụ để upload ảnh gói, chỉnh giá và cập nhật số lượng tồn kho.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
            + Thêm dịch vụ mới
        </a>
    </div>

    <!-- Filter Bar -->
    <form action="{{ route('admin.services.index') }}" method="GET" class="bg-white border border-[#E3E8EF] rounded-[12px] p-4 mb-6 flex flex-wrap items-center gap-3">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Tìm theo tên dịch vụ..."
            class="h-10 px-3.5 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] flex-1 min-w-[200px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >
        <select
            name="category_id"
            class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >
            <option value="">Tất cả nhóm dịch vụ</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $selectedCategoryId === $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
            Lọc
        </button>
        @if($search !== '' || $selectedCategoryId > 0)
            <a href="{{ route('admin.services.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                Xóa lọc
            </a>
        @endif
    </form>

    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Dịch vụ</th>
                        <th class="py-3 px-4">Nhóm</th>
                        <th class="py-3 px-4">Số gói & Tồn kho</th>
                        <th class="py-3 px-4">Giá hiển thị</th>
                        <th class="py-3 px-4">Nhãn</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($services as $service)
                        @php
                            $activePlansCount = $service->plans->where('is_active', true)->count();
                            $hasUnlimitedPlan = $service->plans->where('is_active', true)->contains(fn ($p) => $p->stock === null);
                            $finiteStockSum = $service->plans->where('is_active', true)->whereNotNull('stock')->sum('stock');
                        @endphp
                        <tr>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    @if($service->logo_url)
                                        <img src="{{ $service->logo_url }}" alt="{{ $service->name }}" class="w-9 h-9 rounded-[8px] object-contain bg-[#F5F7FA] border border-[#E3E8EF] p-1">
                                    @else
                                        <span class="w-9 h-9 rounded-[8px] bg-[#F5F7FA] border border-[#E3E8EF] inline-flex items-center justify-center font-bold text-xs text-[#16202E]">
                                            {{ $service->initial_letter }}
                                        </span>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-[#16202E]">{{ $service->name }}</div>
                                        <div class="text-xs text-[#16202E]/60 font-mono">/services/{{ $service->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-[#16202E]/80">{{ $service->category?->name ?? '—' }}</td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-[#16202E]">{{ $activePlansCount }} gói đang mở</div>
                                <div class="text-xs text-[#16202E]/70">
                                    Kho:
                                    @if($hasUnlimitedPlan && $finiteStockSum > 0)
                                        {{ number_format($finiteStockSum) }} + ∞
                                    @elseif($hasUnlimitedPlan)
                                        ∞ (Không giới hạn)
                                    @else
                                        {{ number_format($finiteStockSum) }}
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 font-semibold {{ $service->min_price ? 'text-[#0068FF]' : 'text-[#16202E]/60' }}">
                                {{ $service->formatted_min_price }}
                            </td>
                            <td class="py-3 px-4">
                                @if($service->badge)
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                        {{ $service->badge }}
                                    </span>
                                @else
                                    <span class="text-xs text-[#16202E]/40">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($service->is_active)
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Đang bán</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">Tạm ẩn</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                @if(config('app.storefront_enabled', false))
                                    <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="text-xs text-[#16202E]/70 hover:text-[#0068FF]">Xem</a>
                                @endif
                                <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">Sửa & Giá</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Xóa dịch vụ này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#16202E]/60">Không tìm thấy dịch vụ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="p-4 border-t border-[#E3E8EF]">
                {{ $services->links() }}
            </div>
        @endif
    </div>
@endsection
