<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderRequest;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $this->buildFilteredQuery($request)
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'filters' => [
                'q' => trim((string) $request->query('q', '')),
                'status' => (string) $request->query('status', ''),
                'date_from' => (string) $request->query('date_from', ''),
                'date_to' => (string) $request->query('date_to', ''),
            ],
        ]);
    }

    public function create(): View
    {
        $services = Service::query()->with('plans')->ordered()->get();

        return view('admin.orders.form', [
            'order' => new Order([
                'duration_months' => 1,
                'status' => Order::STATUS_NEW,
                'price' => 0,
            ]),
            'services' => $services,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function store(OrderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->syncStatusTimestamps($data);

        Order::query()->create($data);

        return redirect()
            ->route('admin.orders.index')
            ->with('status', 'Đã tạo đơn hàng mới.');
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
        $data = $request->validated();
        if (empty($data['code'])) {
            $data['code'] = $order->code;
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

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Đã xóa đơn hàng {$order->code}.");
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
                'Khách hàng',
                'Số Zalo',
                'Dịch vụ',
                'Gói',
                'Thời hạn (tháng)',
                'Giá tiền (VNĐ)',
                'Trạng thái',
                'Ghi chú',
                'Ngày tạo',
                'Ngày thanh toán',
                'Ngày bàn giao',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $this->sanitizeCsvCell($order->code),
                    $this->sanitizeCsvCell($order->customer_name),
                    $this->sanitizeCsvCell($order->customer_zalo),
                    $this->sanitizeCsvCell($order->service?->name ?? ''),
                    $this->sanitizeCsvCell($order->servicePlan?->name ?? ''),
                    $order->duration_months,
                    $order->price,
                    $this->sanitizeCsvCell($order->status_label),
                    $this->sanitizeCsvCell($order->note),
                    $order->created_at?->format('Y-m-d H:i:s'),
                    $order->paid_at?->format('Y-m-d H:i:s'),
                    $order->delivered_at?->format('Y-m-d H:i:s'),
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
        $status = trim((string) $request->query('status', ''));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        return Order::query()
            ->with(['service:id,name,slug', 'servicePlan:id,name,tier'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('code', 'like', '%'.$search.'%')
                        ->orWhere('customer_zalo', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== '' && array_key_exists($status, Order::STATUSES), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($dateFrom !== '', function (Builder $query) use ($dateFrom): void {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo !== '', function (Builder $query) use ($dateTo): void {
                $query->whereDate('created_at', '<=', $dateTo);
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

        if ($status === Order::STATUS_PAID && empty($existing?->paid_at)) {
            $data['paid_at'] = now();
        }

        if ($status === Order::STATUS_DELIVERED) {
            if (empty($existing?->paid_at)) {
                $data['paid_at'] = now();
            }
            if (empty($existing?->delivered_at)) {
                $data['delivered_at'] = now();
            }
        }

        return $data;
    }
}
