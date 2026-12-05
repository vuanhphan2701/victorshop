@extends('admin.layouts.app')

@section('title', 'Quản lý khách hàng')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#16202E]">Quản lý Khách hàng</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px]">
                + Thêm khách hàng mới
            </a>
        </div>
    </div>

    <!-- Search Form -->
    <form action="{{ route('admin.customers.index') }}" method="GET" class="bg-white border border-[#E3E8EF] rounded-[12px] p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Tìm tên khách hàng, số điện thoại Zalo, ghi chú..."
            class="flex-1 h-10 px-3.5 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >
        <div class="flex items-center gap-2">
            <button type="submit" class="h-10 px-5 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer">
                Tìm kiếm
            </button>
            @if($search !== '')
                <a href="{{ route('admin.customers.index') }}" class="h-10 px-3 inline-flex items-center text-xs font-medium text-[#0068FF] hover:underline">
                    Xóa
                </a>
            @endif
        </div>
    </form>

    <!-- Customers Table -->
    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Khách hàng</th>
                        <th class="py-3 px-4">Số điện thoại / Zalo</th>
                        <th class="py-3 px-4 text-center">Số đơn đã mua</th>
                        <th class="py-3 px-4">Tổng chi / Tổng nhận / Lãi</th>
                        <th class="py-3 px-4">Mua gần nhất</th>
                        <th class="py-3 px-4">Ghi chú</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($customers as $customer)
                        @php
                            $spent = (int) ($customer->total_spent ?? 0);
                            $received = (int) ($customer->total_received ?? 0);
                            $profit = $received - $spent;
                        @endphp
                        <tr class="hover:bg-[#F5F7FA]/50 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="font-semibold text-[#0068FF] hover:underline">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80 whitespace-nowrap">
                                {{ $customer->zalo_phone ?: '—' }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center justify-center px-2.5 py-0.5 text-xs font-bold text-[#0068FF] bg-[#F5F7FA] border border-[#E3E8EF] hover:border-[#0068FF] rounded-[6px]">
                                    {{ number_format((int) $customer->orders_count) }} đơn
                                </a>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="text-xs text-amber-700 font-medium">Chi: {{ number_format($spent, 0, ',', '.') }}đ</div>
                                <div class="text-sm font-semibold text-[#0068FF]">Nhận: {{ number_format($received, 0, ',', '.') }}đ</div>
                                <div class="text-xs font-semibold {{ $profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    Lãi: {{ $profit < 0 ? '-' : '' }}{{ number_format(abs($profit), 0, ',', '.') }}đ
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80 whitespace-nowrap">
                                {{ $customer->last_purchased_at ? \Illuminate\Support\Carbon::parse($customer->last_purchased_at)->format('d/m/Y') : '—' }}
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80 max-w-xs truncate">
                                {{ $customer->note ?: '—' }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="text-xs font-semibold text-[#0068FF] hover:underline">Xem đơn</a>
                                <a href="{{ route('admin.orders.create', ['customer_id' => $customer->id]) }}" class="text-xs font-semibold text-emerald-600 hover:underline">+ Thêm đơn</a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="text-xs font-semibold text-[#16202E]/70 hover:text-[#16202E] hover:underline">Sửa</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#16202E]/60">Chưa có khách hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-[#E3E8EF]">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
