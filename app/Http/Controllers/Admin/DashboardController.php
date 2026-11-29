<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard statistics:
     * - Leads count today / 7 days / 30 days
     * - Top 10 most clicked services
     * - Pending new orders
     */
    public function index(): View
    {
        $now = now();

        $leadsToday = Lead::query()
            ->where('created_at', '>=', $now->copy()->startOfDay())
            ->count();

        $leads7Days = Lead::query()
            ->where('created_at', '>=', $now->copy()->subDays(7)->startOfDay())
            ->count();

        $leads30Days = Lead::query()
            ->where('created_at', '>=', $now->copy()->subDays(30)->startOfDay())
            ->count();

        $topServiceRows = Lead::query()
            ->select('service_id', DB::raw('COUNT(*) as clicks_count'))
            ->whereNotNull('service_id')
            ->groupBy('service_id')
            ->orderByDesc('clicks_count')
            ->limit(10)
            ->get();

        $serviceMap = Service::withTrashed()
            ->with('category:id,name')
            ->whereIn('id', $topServiceRows->pluck('service_id'))
            ->get()
            ->keyBy('id');

        $topServices = $topServiceRows->map(function ($row) use ($serviceMap) {
            return [
                'service' => $serviceMap->get($row->service_id),
                'clicks_count' => (int) $row->clicks_count,
            ];
        })->filter(fn ($item) => $item['service'] !== null)->values();

        $pendingOrders = Order::query()
            ->with(['service:id,name,slug', 'servicePlan:id,name,tier'])
            ->whereIn('status', [Order::STATUS_NEW, Order::STATUS_CONTACTED])
            ->ordered()
            ->limit(15)
            ->get();

        $pendingOrdersCount = Order::query()
            ->whereIn('status', [Order::STATUS_NEW, Order::STATUS_CONTACTED])
            ->count();

        $completedOrdersCount = Order::query()
            ->whereIn('status', [Order::STATUS_PAID, Order::STATUS_DELIVERED])
            ->count();

        $totalRevenue = (int) Order::query()
            ->whereIn('status', [Order::STATUS_PAID, Order::STATUS_DELIVERED])
            ->sum('price');

        $totalSpent = (int) Order::query()
            ->whereIn('status', [Order::STATUS_PAID, Order::STATUS_DELIVERED])
            ->sum('cost_price');

        $totalProfit = $totalRevenue - $totalSpent;

        $totalServicesCount = Service::query()->count();

        return view('admin.dashboard', [
            'leadsToday' => $leadsToday,
            'leads7Days' => $leads7Days,
            'leads30Days' => $leads30Days,
            'topServices' => $topServices,
            'pendingOrders' => $pendingOrders,
            'pendingOrdersCount' => $pendingOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'totalRevenue' => $totalRevenue,
            'totalSpent' => $totalSpent,
            'totalProfit' => $totalProfit,
            'totalServicesCount' => $totalServicesCount,
        ]);
    }
}
