@extends('admin.layouts.app')

@section('title', 'Bảng điều khiển')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Tổng quan hoạt động</h1>
            <p class="text-sm text-[#16202E]/70">Thống kê lượt khách bấm Zalo và đơn hàng cần xử lý.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
                + Tạo đơn hàng mới
            </a>
            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px]">
                Cập nhật giá dịch vụ
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Lead hôm nay</p>
            <p class="text-3xl font-bold text-[#0068FF] mt-2">{{ number_format($leadsToday) }}</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Lượt bấm nút Zalo trong ngày</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Lead 7 ngày qua</p>
            <p class="text-3xl font-bold text-[#16202E] mt-2">{{ number_format($leads7Days) }}</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tổng lượt bấm 7 ngày gần nhất</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Lead 30 ngày qua</p>
            <p class="text-3xl font-bold text-[#16202E] mt-2">{{ number_format($leads30Days) }}</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tổng lượt bấm 30 ngày gần nhất</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Đơn chờ xử lý</p>
            <p class="text-3xl font-bold text-[#16202E] mt-2">{{ number_format($pendingOrdersCount) }}</p>
            <p class="text-xs text-[#16202E]/60 mt-1">Tổng dịch vụ: {{ $totalServicesCount }}</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Doanh thu đã chốt</p>
            <p class="text-2xl font-bold text-[#0068FF] mt-2">{{ number_format($totalRevenue, 0, ',', '.') }}đ</p>
            <p class="text-xs text-[#16202E]/70 mt-1">
                Đã chi: <strong class="text-amber-700">{{ number_format($totalSpent, 0, ',', '.') }}đ</strong>
                · Lãi: <strong class="{{ $totalProfit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $totalProfit < 0 ? '-' : '' }}{{ number_format(abs($totalProfit), 0, ',', '.') }}đ</strong>
            </p>
            <p class="text-xs text-[#16202E]/60 mt-0.5">Đã hoàn tất: {{ number_format($completedOrdersCount) }} đơn</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Top 10 Most Clicked Services -->
        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#16202E]">Top 10 dịch vụ bấm nhiều nhất</h2>
                <a href="{{ route('admin.leads.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">Xem tất cả</a>
            </div>

            @if($topServices->isEmpty())
                <p class="text-sm text-[#16202E]/60 py-6 text-center">Chưa có dữ liệu lượt bấm theo dịch vụ.</p>
            @else
                <div class="divide-y divide-[#E3E8EF]">
                    @foreach($topServices as $item)
                        <div class="py-2.5 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <a href="{{ route('admin.services.edit', $item['service']) }}" class="font-semibold text-[#16202E] hover:text-[#0068FF] truncate block">
                                    {{ $item['service']->name }}
                                </a>
                                <span class="text-xs text-[#16202E]/60">{{ $item['service']->category?->name }}</span>
                            </div>
                            <span class="shrink-0 px-2.5 py-0.5 text-xs font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                {{ number_format($item['clicks_count']) }} lượt
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Pending Orders -->
        <div class="lg:col-span-2 bg-white border border-[#E3E8EF] rounded-[12px] p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#16202E]">Đơn hàng mới chờ xử lý</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">Quản lý đơn hàng</a>
            </div>

            @if($pendingOrders->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm text-[#16202E]/60">Không có đơn hàng nào đang chờ xử lý.</p>
                    <a href="{{ route('admin.orders.create') }}" class="inline-block mt-3 text-xs font-semibold text-[#0068FF] hover:underline">
                        + Nhập đơn hàng mới chốt qua Zalo
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/60">
                                <th class="py-2.5 pr-3">Mã đơn</th>
                                <th class="py-2.5 px-3">Khách hàng</th>
                                <th class="py-2.5 px-3">Dịch vụ / Gói</th>
                                <th class="py-2.5 px-3">Giá tiền</th>
                                <th class="py-2.5 px-3">Trạng thái</th>
                                <th class="py-2.5 pl-3 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E3E8EF]">
                            @foreach($pendingOrders as $order)
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-[#16202E]">{{ $order->code }}</td>
                                    <td class="py-3 px-3">
                                        <div class="font-medium text-[#16202E]">{{ $order->customer_name }}</div>
                                        <div class="text-xs text-[#16202E]/70">Zalo: {{ $order->customer_zalo }}</div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-medium">{{ $order->service?->name ?? '—' }}</div>
                                        <div class="text-xs text-[#16202E]/70">
                                            {{ $order->servicePlan?->name ?? '—' }} ({{ $order->duration_months }} tháng)
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-[#0068FF]">{{ $order->formatted_price }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 text-xs font-medium bg-[#F5F7FA] border border-[#E3E8EF] rounded-[6px]">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td class="py-3 pl-3 text-right">
                                        <a href="{{ route('admin.orders.edit', $order) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">
                                            Xử lý
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
