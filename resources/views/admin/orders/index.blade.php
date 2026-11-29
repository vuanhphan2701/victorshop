@extends('admin.layouts.app')

@section('title', 'Quản lý mã đơn & người mua')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Quản lý Mã đơn & Người đã mua</h1>
            <p class="text-sm text-[#16202E]/70">Tra cứu theo mã đơn, người mua, thời gian đã mua, lọc theo từng dịch vụ/gói và xuất báo cáo CSV.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.orders.export-csv', request()->query()) }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px]">
                Xuất file CSV
            </a>
            <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
                + Nhập mã đơn mới
            </a>
        </div>
    </div>

    <!-- Admin-only Financial Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Tổng tiền đã chi (Giá gốc)</p>
            <p class="text-2xl font-bold text-amber-700 mt-1.5">{{ number_format($summary['total_spent'], 0, ',', '.') }}đ</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tính trên {{ number_format($summary['orders_count']) }} đơn (không tính đơn hủy)</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Tổng tiền đã nhận (Giá bán)</p>
            <p class="text-2xl font-bold text-[#0068FF] mt-1.5">{{ number_format($summary['total_received'], 0, ',', '.') }}đ</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tổng giá bán thu về theo bộ lọc hiện tại</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Doanh thu (Lợi nhuận thực)</p>
            <p class="text-2xl font-bold {{ $summary['total_profit'] >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1.5">
                {{ $summary['total_profit'] < 0 ? '-' : '' }}{{ number_format(abs($summary['total_profit']), 0, ',', '.') }}đ
            </p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tổng đã nhận − Tổng đã chi (chỉ Admin thấy)</p>
        </div>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.orders.index') }}" method="GET" class="bg-white border border-[#E3E8EF] rounded-[12px] p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input
            type="search"
            name="q"
            value="{{ $filters['q'] }}"
            placeholder="Tìm mã đơn, tên khách, Zalo, ghi chú..."
            class="h-10 px-3.5 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >

        <select name="service_id" class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none">
            <option value="">Tất cả dịch vụ</option>
            @foreach($services as $srv)
                <option value="{{ $srv->id }}" {{ $filters['service_id'] === $srv->id ? 'selected' : '' }}>
                    {{ $srv->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none">
            <option value="">Tất cả trạng thái</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" {{ $filters['status'] === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <input
            type="date"
            name="date_from"
            value="{{ $filters['date_from'] }}"
            title="Từ ngày mua"
            class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >

        <input
            type="date"
            name="date_to"
            value="{{ $filters['date_to'] }}"
            title="Đến ngày mua"
            class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >

        <div class="flex items-center gap-2">
            <button type="submit" class="h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer flex-1">
                Lọc đơn
            </button>
            @if($filters['q'] !== '' || $filters['service_id'] > 0 || $filters['service_plan_id'] > 0 || $filters['status'] !== '' || $filters['date_from'] !== '' || $filters['date_to'] !== '')
                <a href="{{ route('admin.orders.index') }}" class="h-10 px-3 inline-flex items-center text-xs font-medium text-[#0068FF] hover:underline">
                    Xóa
                </a>
            @endif
        </div>
    </form>

    <!-- Orders Table -->
    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Mã đơn</th>
                        <th class="py-3 px-4">Người đã mua / Zalo</th>
                        <th class="py-3 px-4">Dịch vụ & Gói đã mua</th>
                        <th class="py-3 px-4">Thời gian đã mua</th>
                        <th class="py-3 px-4">Thời hạn</th>
                        <th class="py-3 px-4">Giá gốc / Giá bán / Lãi</th>
                        <th class="py-3 px-4">Ghi chú</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($orders as $order)
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-[#0068FF] whitespace-nowrap">
                                {{ $order->code }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#16202E]">{{ $order->customer_name }}</div>
                                <div class="text-xs text-[#16202E]/70">Zalo: {{ $order->customer_zalo }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-[#16202E]">{{ $order->service?->name ?? '—' }}</div>
                                <div class="text-xs text-[#16202E]/70">
                                    {{ $order->servicePlan?->name ?? 'Tùy chọn' }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs font-medium text-[#16202E] whitespace-nowrap">
                                {{ ($order->purchased_at ?? $order->created_at)?->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 text-xs font-medium text-[#16202E] whitespace-nowrap">
                                {{ $order->expires_at ? $order->expires_at->format('d/m/Y') : '—' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="text-xs text-amber-700 font-medium">Gốc: {{ $order->formatted_cost_price }}</div>
                                <div class="text-sm font-semibold text-[#0068FF]">Bán: {{ $order->formatted_price }}</div>
                                <div class="text-xs font-semibold {{ $order->profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    Lãi: {{ $order->formatted_profit }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80 max-w-xs">
                                {{ $order->note ?: '—' }}
                            </td>
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="h-8 px-2 text-xs font-medium bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px] focus:border-[#0068FF] focus:outline-none"
                                    >
                                        @foreach($statuses as $stKey => $stLabel)
                                            <option value="{{ $stKey }}" {{ $order->status === $stKey ? 'selected' : '' }}>
                                                {{ $stLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.orders.edit', $order) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">Sửa</a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Xóa đơn hàng {{ $order->code }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-[#16202E]/60">Chưa có đơn hàng nào khớp bộ lọc.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-[#E3E8EF]">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
