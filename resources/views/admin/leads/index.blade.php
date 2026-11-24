@extends('admin.layouts.app')

@section('title', 'Thống kê lượt bấm Zalo (Leads)')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#16202E]">Danh sách lượt bấm Zalo (Leads)</h1>
        <p class="text-sm text-[#16202E]/70">Ghi nhận mỗi lần khách bấm nút "Mua qua Zalo" hoặc nút Zalo tư vấn trên website.</p>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.leads.index') }}" method="GET" class="bg-white border border-[#E3E8EF] rounded-[12px] p-4 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <select name="service_id" class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none">
            <option value="">Tất cả dịch vụ & nút chung</option>
            @foreach($services as $srv)
                <option value="{{ $srv->id }}" {{ $filters['service_id'] === $srv->id ? 'selected' : '' }}>
                    {{ $srv->name }}
                </option>
            @endforeach
        </select>

        <input
            type="date"
            name="date_from"
            value="{{ $filters['date_from'] }}"
            class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >

        <input
            type="date"
            name="date_to"
            value="{{ $filters['date_to'] }}"
            class="h-10 px-3 text-sm bg-[#F5F7FA] border border-[#E3E8EF] rounded-[8px] focus:bg-white focus:border-[#0068FF] focus:outline-none"
        >

        <div class="flex items-center gap-2">
            <button type="submit" class="h-10 px-4 text-sm font-semibold text-white bg-[#0068FF] hover:bg-[#0055D4] rounded-[8px] cursor-pointer flex-1">
                Lọc dữ liệu
            </button>
            @if($filters['service_id'] > 0 || $filters['date_from'] !== '' || $filters['date_to'] !== '')
                <a href="{{ route('admin.leads.index') }}" class="h-10 px-3 inline-flex items-center text-xs font-medium text-[#0068FF] hover:underline">
                    Xóa
                </a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-[#E3E8EF] rounded-[12px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F7FA] border-b border-[#E3E8EF] text-xs uppercase text-[#16202E]/70">
                    <tr>
                        <th class="py-3 px-4">Thời gian</th>
                        <th class="py-3 px-4">Dịch vụ</th>
                        <th class="py-3 px-4">Gói & Thời hạn</th>
                        <th class="py-3 px-4">Giá lúc bấm</th>
                        <th class="py-3 px-4">IP / Nguồn UTM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E8EF]">
                    @forelse($leads as $lead)
                        <tr>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80 whitespace-nowrap">
                                {{ $lead->created_at?->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-[#16202E]">
                                {{ $lead->service?->name ?? 'Nút Zalo tư vấn chung' }}
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/80">
                                @if($lead->servicePlan)
                                    {{ $lead->servicePlan->name }} ({{ $lead->duration_months }} tháng)
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-3 px-4 font-medium text-[#0068FF]">
                                {{ $lead->formatted_price_at_click }}
                            </td>
                            <td class="py-3 px-4 text-xs text-[#16202E]/70">
                                <div>IP: {{ $lead->ip ?? '—' }}</div>
                                @if($lead->utm_source || $lead->utm_campaign)
                                    <div class="text-[#0068FF]">UTM: {{ $lead->utm_source }} / {{ $lead->utm_campaign }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#16202E]/60">Chưa có lượt bấm Zalo nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-[#E3E8EF]">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
@endsection
