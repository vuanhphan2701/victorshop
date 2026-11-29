<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderRequest;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Services\CatalogCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filteredQuery = $this->buildFilteredQuery($request);

        // Financial summary for non-cancelled orders matching current filters (Admin-only)
        $summaryQuery = (clone $filteredQuery)->where('status', '!=', Order::STATUS_CANCELLED);
        $totalSpent = (int) (clone $summaryQuery)->sum('cost_price');
        $totalReceived = (int) (clone $summaryQuery)->sum('price');
        $totalProfit = $totalReceived - $totalSpent;
        $filteredActiveCount = (int) (clone $summaryQuery)->count();

        $orders = $filteredQuery
            ->paginate(20)
            ->withQueryString();

        $services = Service::query()->ordered()->get(['id', 'name']);

        return view('admin.orders.index', [
            'orders' => $orders,
            'services' => $services,
            'statuses' => Order::STATUSES,
            'summary' => [
                'total_spent' => $totalSpent,
                'total_received' => $totalReceived,
                'total_profit' => $totalProfit,
                'orders_count' => $filteredActiveCount,
            ],
            'filters' => [
                'q' => trim((string) $request->query('q', '')),
                'service_id' => $request->integer('service_id'),
                'service_plan_id' => $request->integer('service_plan_id'),
                'status' => (string) $request->query('status', ''),
                'date_from' => (string) $request->query('date_from', ''),
                'date_to' => (string) $request->query('date_to', ''),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $services = Service::query()->with('plans')->ordered()->get();
        $preselectedServiceId = $request->integer('service_id') ?: null;
        $preselectedPlanId = $request->integer('service_plan_id') ?: null;
        $preselectedPrice = 0;

        if ($preselectedPlanId) {
            $plan = ServicePlan::query()->find($preselectedPlanId);
            if ($plan) {
                $preselectedServiceId = $plan->service_id;
                $preselectedPrice = (int) ($plan->primary_price ?? 0);
            }
        }

        return view('admin.orders.form', [
            'order' => new Order([
                'service_id' => $preselectedServiceId,
                'service_plan_id' => $preselectedPlanId,
                'duration_months' => 1,
                'status' => Order::STATUS_DELIVERED,
                'cost_price' => 0,
                'price' => $preselectedPrice,
                'purchased_at' => now(),
                'expires_at' => now()->addMonth(),
            ]),
            'services' => $services,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function store(OrderRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['decrement_stock']);
        if (empty($data['purchased_at'])) {
            $data['purchased_at'] = now();
        }
        $data = $this->syncStatusTimestamps($data);

        $order = Order::query()->create($data);

        if ($request->boolean('decrement_stock') && ! empty($order->service_plan_id)) {
            $plan = ServicePlan::query()->find($order->service_plan_id);
            if ($plan && $plan->safeDecrementStock()) {
                CatalogCacheService::flushAll();
            }
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Đã tạo đơn hàng {$order->code} cho khách \"{$order->customer_name}\".");
    }

    public function edit(Order $order): View
    {
        $services = Service::query()->with('plans')->ordered()->get();

        return view('admin.orders.form', [
            'order' => $order,
            'services' => $services,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function update(OrderRequest $request, Order $order): RedirectResponse
    {
        $data = $request->safe()->except(['decrement_stock']);
        if (empty($data['code'])) {
            $data['code'] = $order->code;
        }
        if (empty($data['purchased_at'])) {
            $data['purchased_at'] = $order->purchased_at ?? $order->created_at ?? now();
        }
        $data = $this->syncStatusTimestamps($data, $order);

        $order->update($data);

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Đã cập nhật đơn hàng {$order->code}.");
    }

    public function updateStatus(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = $request->validated('status');
        $updates = $this->syncStatusTimestamps(['status' => $status], $order);

        $order->update($updates);

        return back()->with('status', "Đã chuyển trạng thái đơn {$order->code} sang \"{$order->status_label}\".");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return back()->with('status', "Đã xóa đơn hàng {$order->code}.");
    }

    /**
     * Export filtered orders to a UTF-8 BOM CSV file (protected against CSV Formula Injection).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $orders = $this->buildFilteredQuery($request)->get();
        $filename = 'victorshop-orders-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Mã đơn',
                'Người đã mua',
                'Số Zalo / Liên hệ',
                'Dịch vụ',
                'Gói đã mua',
                'Thời hạn',
                'Giá gốc (VNĐ)',
                'Giá bán (VNĐ)',
                'Lợi nhuận (VNĐ)',
                'Trạng thái',
                'Ghi chú tài khoản / Bảo hành',
                'Thời gian đã mua',
                'Ngày thanh toán',
                'Ngày bàn giao',
            ]);

            foreach ($orders as $order) {
                $purchasedTime = ($order->purchased_at ?? $order->created_at)?->format('Y-m-d');
                $expiresTime = $order->expires_at?->format('Y-m-d') ?? '';

                fputcsv($handle, [
                    $this->sanitizeCsvCell($order->code),
                    $this->sanitizeCsvCell($order->customer_name),
                    $this->sanitizeCsvCell($order->customer_zalo),
                    $this->sanitizeCsvCell($order->service?->name ?? ''),
                    $this->sanitizeCsvCell($order->servicePlan?->name ?? ''),
                    $expiresTime,
                    $order->cost_price,
                    $order->price,
                    $order->profit,
                    $this->sanitizeCsvCell($order->status_label),
                    $this->sanitizeCsvCell($order->note),
                    $purchasedTime,
                    $order->paid_at?->format('Y-m-d'),
                    $order->delivered_at?->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Prevent CSV Formula Injection when opening exported files in Excel / LibreOffice.
     */
    protected function sanitizeCsvCell(?string $value): string
    {
        $str = (string) $value;
        if ($str === '') {
            return '';
        }

        if (preg_match('/^[=\-+@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }

    protected function buildFilteredQuery(Request $request): Builder
    {
        $search = trim((string) $request->query('q', ''));
        $serviceId = $request->integer('service_id');
        $servicePlanId = $request->integer('service_plan_id');
        $status = trim((string) $request->query('status', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        return Order::query()
            ->with(['service:id,name,slug', 'servicePlan:id,name,tier'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('code', 'like', '%'.$search.'%')
                        ->orWhere('customer_zalo', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhere('note', 'like', '%'.$search.'%');
                });
            })
            ->when($serviceId > 0, function (Builder $query) use ($serviceId): void {
                $query->where('service_id', $serviceId);
            })
            ->when($servicePlanId > 0, function (Builder $query) use ($servicePlanId): void {
                $query->where('service_plan_id', $servicePlanId);
            })
            ->when($status !== '' && array_key_exists($status, Order::STATUSES), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($dateFrom !== '', function (Builder $query) use ($dateFrom): void {
                $query->whereRaw('DATE(COALESCE(purchased_at, created_at)) >= ?', [$dateFrom]);
            })
            ->when($dateTo !== '', function (Builder $query) use ($dateTo): void {
                $query->whereRaw('DATE(COALESCE(purchased_at, created_at)) <= ?', [$dateTo]);
            })
            ->ordered();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function syncStatusTimestamps(array $data, ?Order $existing = null): array
    {
        $status = $data['status'] ?? $existing?->status;
        $referenceTime = ! empty($data['purchased_at'])
            ? $data['purchased_at']
            : ($existing?->purchased_at ?? now());

        if ($status === Order::STATUS_PAID && empty($existing?->paid_at)) {
            $data['paid_at'] = $referenceTime;
        }

        if ($status === Order::STATUS_DELIVERED) {
            if (empty($existing?->paid_at)) {
                $data['paid_at'] = $referenceTime;
            }
            if (empty($existing?->delivered_at)) {
                $data['delivered_at'] = $referenceTime;
            }
        }

        return $data;
    }
}
