@extends('admin.layouts.app')

@section('title', 'Khách hàng: ' . $customer->name)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('admin.customers.index') }}" class="text-xs font-medium text-[#0068FF] hover:underline">
                ← Quay lại danh sách khách hàng
            </a>
            <h1 class="text-2xl font-bold text-[#16202E] mt-1">
                {{ $customer->name }}
            </h1>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-[#16202E]/75 mt-1">
                <span>SĐT / Zalo: <strong class="text-[#16202E]">{{ $customer->zalo_phone ?: 'Chưa cập nhật' }}</strong></span>
                <span>Tổng số đơn: <strong class="text-[#0068FF]">{{ number_format($summary['orders_count']) }} đơn</strong></span>
            </div>
            @if($customer->note)
                <p class="text-xs text-[#16202E]/70 mt-1.5 bg-white inline-block px-3 py-1.5 border border-[#E3E8EF] rounded-[8px]">
                    Ghi chú: {{ $customer->note }}
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-[#16202E] bg-white border border-[#E3E8EF] hover:border-[#0068FF] rounded-[8px]">
                Sửa thông tin khách
            </a>
            <a href="{{ route('admin.orders.create', ['customer_id' => $customer->id]) }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
                + Thêm đơn mới cho khách này
            </a>
        </div>
    </div>

    <!-- Financial Summary Cards for this Customer -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Tổng tiền đã chi</p>
            <p class="text-2xl font-bold text-amber-700 mt-1.5">{{ number_format($summary['total_spent'], 0, ',', '.') }}đ</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Tổng tiền đã nhận</p>
            <p class="text-2xl font-bold text-[#0068FF] mt-1.5">{{ number_format($summary['total_received'], 0, ',', '.') }}đ</p>
        </div>

        <div class="bg-white border border-[#E3E8EF] rounded-[12px] p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#16202E]/60">Doanh thu</p>
            <p class="text-2xl font-bold {{ $summary['total_profit'] >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1.5">
                {{ $summary['total_profit'] < 0 ? '-' : '' }}{{ number_format(abs($summary['total_profit']), 0, ',', '.') }}đ
            </p>
        </div>
    </div>

    <!-- All Orders of this Customer -->
    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E3E8EF] flex items-center justify-between">
            <h2 class="text-base font-bold text-[#16202E]">
                Lịch sử đơn hàng đã mua ({{ $orders->total() }} đơn)
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Mã đơn</th>
                        <th class="py-3 px-4">Dịch vụ & Gói đã mua</th>
                        <th class="py-3 px-4">Thời gian đã mua</th>
                        <th class="py-3 px-4">Thời hạn</th>
                        <th class="py-3 px-4">Giá gốc / Giá bán / Lãi</th>
                        <th class="py-3 px-4">Ghi chú</th>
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
                                <div class="font-medium text-[#16202E]">{{ $order->service?->name ?? '—' }}</div>
                                <div class="text-xs text-[#16202E]/70">
                                    {{ $order->servicePlan?->name ?? 'Tùy chọn' }}
                                </div>
                                @if($order->source)
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[11px] font-medium text-[#16202E]/80 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[4px]">
                                        Nguồn: {{ $order->source }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs font-medium text-[#16202E] whitespace-nowrap">
                                {{ ($order->purchased_at ?? $order->created_at)?->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 text-xs font-medium text-[#16202E] whitespace-nowrap">
                                <div>{{ $order->expires_at ? $order->expires_at->format('d/m/Y') : '—' }}</div>
                                @if($order->no_warranty)
                                    <span class="inline-block mt-1 px-1.5 py-0.5 text-[10px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 rounded-[4px]">
                                        Không bảo hành
                                    </span>
                                @elseif($order->isWarrantyActive())
                                    <span class="inline-block mt-1 px-1.5 py-0.5 text-[10px] font-semibold text-[#0068FF] bg-[#F5F7FA] border border-[#0068FF]/40 rounded-[4px]">
                                        Còn hạn BH
                                    </span>
                                @else
                                    <span class="inline-block mt-1 px-1.5 py-0.5 text-[10px] font-semibold text-[#16202E]/60 bg-[#F5F7FA] border border-[#E3E8EF] rounded-[4px]">
                                        Hết hạn
                                    </span>
                                @endif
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
                            <td colspan="7" class="py-8 text-center text-[#16202E]/60">
                                Khách hàng này chưa có đơn hàng nào.
                            </td>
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
