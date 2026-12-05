<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->withCount([
                'orders as orders_count' => fn (Builder $q) => $q->where('status', '!=', Order::STATUS_CANCELLED),
            ])
            ->withSum([
                'orders as total_spent' => fn (Builder $q) => $q->where('status', '!=', Order::STATUS_CANCELLED),
            ], 'cost_price')
            ->withSum([
                'orders as total_received' => fn (Builder $q) => $q->where('status', '!=', Order::STATUS_CANCELLED),
            ], 'price')
            ->withMax([
                'orders as last_purchased_at' => fn (Builder $q) => $q->where('status', '!=', Order::STATUS_CANCELLED),
            ], 'purchased_at')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('zalo_phone', 'like', '%'.$search.'%')
                        ->orWhere('note', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('orders_count')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.customers.form', [
            'customer' => new Customer(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'zalo_phone' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'name.required' => 'Vui lòng nhập tên khách hàng.',
        ]);

        $data['zalo_phone'] = trim((string) ($data['zalo_phone'] ?? '')) ?: null;

        $customer = Customer::query()->create($data);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('status', "Đã tạo hồ sơ khách hàng \"{$customer->name}\".");
    }

    public function show(Customer $customer): View
    {
        $summaryQuery = $customer->orders()->where('status', '!=', Order::STATUS_CANCELLED);
        $totalSpent = (int) (clone $summaryQuery)->sum('cost_price');
        $totalReceived = (int) (clone $summaryQuery)->sum('price');
        $totalProfit = $totalReceived - $totalSpent;
        $ordersCount = (int) (clone $summaryQuery)->count();

        $orders = $customer->orders()
            ->with(['service:id,name,slug', 'servicePlan:id,name,tier'])
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'summary' => [
                'orders_count' => $ordersCount,
                'total_spent' => $totalSpent,
                'total_received' => $totalReceived,
                'total_profit' => $totalProfit,
            ],
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('admin.customers.form', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'zalo_phone' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:5000'],
        ], [
            'name.required' => 'Vui lòng nhập tên khách hàng.',
        ]);

        $data['zalo_phone'] = trim((string) ($data['zalo_phone'] ?? '')) ?: null;
        $customer->update($data);

        // Keep customer_name and customer_zalo synced on linked orders
        $customer->orders()->update([
            'customer_name' => $customer->name,
            'customer_zalo' => (string) ($customer->zalo_phone ?? ''),
        ]);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('status', "Đã cập nhật hồ sơ khách hàng \"{$customer->name}\".");
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $name = $customer->name;
        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('status', "Đã xóa hồ sơ khách hàng \"{$name}\" (các đơn hàng cũ vẫn được giữ nguyên).");
    }
}
