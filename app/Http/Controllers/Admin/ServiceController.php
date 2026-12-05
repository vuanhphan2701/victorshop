<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlanOrderStoreRequest;
use App\Http\Requests\Admin\ServicePlanBulkUpdateRequest;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Services\CatalogCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->ordered()->get();
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->integer('category_id');

        $services = Service::query()
            ->with(['category:id,name', 'plans'])
            ->when($categoryId > 0, fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'categories' => $categories,
            'search' => $search,
            'selectedCategoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()->ordered()->get();

        return view('admin.services.form', [
            'service' => new Service([
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => (int) Service::query()->max('sort_order') + 1,
            ]),
            'categories' => $categories,
            'plans' => collect(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['logo', 'remove_logo']);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $service = Service::query()->create($data);

        $this->ensureDefaultPlansExist($service);
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('status', 'Đã tạo dịch vụ mới. Bạn có thể cập nhật giá các gói ngay bên dưới.');
    }

    public function edit(Service $service): View
    {
        $this->ensureDefaultPlansExist($service);
        $service->load([
            'plans.orders' => fn ($q) => $q->ordered(),
        ]);

        $categories = Category::query()->ordered()->get();

        return view('admin.services.form', [
            'service' => $service,
            'categories' => $categories,
            'plans' => $service->plans,
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->safe()->except(['logo', 'remove_logo']);

        if ($request->boolean('remove_logo') && $service->logo_path) {
            Storage::disk('public')->delete($service->logo_path);
            $data['logo_path'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($service->logo_path) {
                Storage::disk('public')->delete($service->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $service->update($data);
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('status', 'Đã lưu thông tin dịch vụ.');
    }

    /**
     * Quick update for all plans of a service:
     * supports plan image uploads, prices, stock quantities, adding new plans, and deleting plans.
     */
    public function updatePlans(ServicePlanBulkUpdateRequest $request, Service $service): RedirectResponse
    {
        $plansInput = $request->validated('plans');
        $indexedPlans = [];
        $fallbackOrder = 1;
        foreach ($plansInput as $key => $item) {
            $indexedPlans[] = [
                'key' => $key,
                'item' => $item,
                'sort_order' => isset($item['sort_order']) ? (int) $item['sort_order'] : $fallbackOrder,
                'original_pos' => $fallbackOrder,
            ];
            $fallbackOrder++;
        }

        usort($indexedPlans, static function (array $a, array $b): int {
            return [$a['sort_order'], $a['original_pos']] <=> [$b['sort_order'], $b['original_pos']];
        });

        $sortOrder = 1;

        foreach ($indexedPlans as $entry) {
            $key = $entry['key'];
            $item = $entry['item'];
            $planId = isset($item['id']) ? (int) $item['id'] : null;

            $existing = null;
            if ($planId) {
                $existing = ServicePlan::query()
                    ->where('service_id', $service->id)
                    ->where('id', $planId)
                    ->first();
            } elseif (in_array($key, [ServicePlan::TIER_BASIC, ServicePlan::TIER_PRO, ServicePlan::TIER_VIP], true)) {
                $existing = ServicePlan::query()
                    ->where('service_id', $service->id)
                    ->where('tier', $key)
                    ->first();
            }

            if (! empty($item['delete'])) {
                if ($existing) {
                    if ($existing->image_path) {
                        Storage::disk('public')->delete($existing->image_path);
                    }
                    $existing->delete();
                }

                continue;
            }

            $featuresText = (string) ($item['features_text'] ?? '');
            $features = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $featuresText) ?: []),
                fn (string $line) => $line !== ''
            ));

            $tier = $item['tier'] ?? (in_array($key, [ServicePlan::TIER_BASIC, ServicePlan::TIER_PRO, ServicePlan::TIER_VIP], true) ? $key : ServicePlan::TIER_PRO);

            $imagePath = $existing?->image_path;

            if (! empty($item['remove_image']) && $imagePath) {
                Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }

            $uploadedFile = $request->file("plans.{$key}.image");
            if ($uploadedFile) {
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $uploadedFile->store('plan-logos', 'public');
            }

            $attributes = [
                'service_id' => $service->id,
                'tier' => $tier,
                'name' => $item['name'],
                'image_path' => $imagePath,
                'duration_label' => $item['duration_label'] ?? null,
                'warranty_label' => $item['warranty_label'] ?? null,
                'description' => $item['description'] ?? null,
                'features' => $features,
                'price_1m' => $item['price_1m'] ?? null,
                'price_3m' => $item['price_3m'] ?? null,
                'price_12m' => $item['price_12m'] ?? null,
                'stock' => array_key_exists('stock', $item) ? $item['stock'] : null,
                'is_active' => (bool) $item['is_active'],
                'sort_order' => $sortOrder++,
            ];

            if ($existing) {
                $existing->update($attributes);
            } else {
                ServicePlan::query()->create($attributes);
            }
        }

        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('status', 'Đã cập nhật bảng giá, ảnh và số lượng các gói dịch vụ.');
    }

    /**
     * Quick manual logging of a buyer + order code + purchased timestamp directly inside a plan card.
     */
    public function storePlanOrder(PlanOrderStoreRequest $request, Service $service, ServicePlan $plan): RedirectResponse
    {
        if ($plan->service_id !== $service->id) {
            abort(404);
        }

        $validated = $request->validated();
        $purchasedAt = ! empty($validated['purchased_at']) ? $validated['purchased_at'] : now();
        $expiresAt = ! empty($validated['expires_at']) ? $validated['expires_at'] : null;
        $costPrice = isset($validated['cost_price']) ? (int) $validated['cost_price'] : 0;
        $price = $validated['price'] !== null ? (int) $validated['price'] : (int) ($plan->primary_price ?? 0);
        $customer = Customer::resolveOrCreate(null, (string) $validated['customer_name'], $validated['customer_zalo'] ?? null);

        $order = Order::query()->create([
            'code' => $validated['code'] ?? null,
            'customer_id' => $customer->id,
            'customer_name' => $validated['customer_name'],
            'customer_zalo' => ! empty($validated['customer_zalo']) ? $validated['customer_zalo'] : 'Ghi chú trực tiếp',
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
            'duration_months' => 1,
            'cost_price' => $costPrice,
            'price' => $price,
            'status' => Order::STATUS_DELIVERED,
            'note' => $validated['note'] ?? null,
            'purchased_at' => $purchasedAt,
            'expires_at' => $expiresAt,
            'no_warranty' => ! empty($validated['no_warranty']),
            'source' => $validated['source'] ?? null,
            'paid_at' => $purchasedAt,
            'delivered_at' => $purchasedAt,
        ]);

        return redirect()
            ->to(route('admin.services.edit', $service).'#plan-buyers-'.$plan->id)
            ->with('status', "Đã ghi nhận mã đơn {$order->code} cho khách \"{$order->customer_name}\" vào gói \"{$plan->name}\".");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Đã xóa dịch vụ.');
    }

    protected function ensureDefaultPlansExist(Service $service): void
    {
        if ($service->plans()->exists()) {
            return;
        }

        ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => $service->name,
            'duration_label' => null,
            'warranty_label' => 'Bảo hành Full',
            'description' => null,
            'features' => [
                "Tài khoản / Gói dịch vụ {$service->name} bản quyền",
                'Nhận tài khoản nhanh & hỗ trợ bảo hành trực tiếp qua Zalo',
            ],
            'price_1m' => null,
            'price_3m' => null,
            'price_12m' => null,
            'stock' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }
}
