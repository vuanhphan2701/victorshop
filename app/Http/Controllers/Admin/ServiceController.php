<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServicePlanBulkUpdateRequest;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Category;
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
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->ordered()
            ->paginate(25)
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
            'plansByTier' => collect(),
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
            ->with('status', 'Đã tạo dịch vụ mới. Bạn có thể cập nhật giá các gói Basic / Pro / VIP ngay bên dưới.');
    }

    public function edit(Service $service): View
    {
        $this->ensureDefaultPlansExist($service);
        $service->load('plans');

        $categories = Category::query()->ordered()->get();
        $plansByTier = $service->plans->keyBy('tier');

        return view('admin.services.form', [
            'service' => $service,
            'categories' => $categories,
            'plansByTier' => $plansByTier,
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
     * Quick update for Basic / Pro / VIP plans right inside the service edit page.
     */
    public function updatePlans(ServicePlanBulkUpdateRequest $request, Service $service): RedirectResponse
    {
        $plansInput = $request->validated('plans');
        $sortMap = [
            ServicePlan::TIER_BASIC => 1,
            ServicePlan::TIER_PRO => 2,
            ServicePlan::TIER_VIP => 3,
        ];

        foreach ($sortMap as $tier => $sortOrder) {
            if (! isset($plansInput[$tier])) {
                continue;
            }

            $item = $plansInput[$tier];
            $featuresText = (string) ($item['features_text'] ?? '');
            $features = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $featuresText) ?: []),
                fn (string $line) => $line !== ''
            ));

            ServicePlan::query()->updateOrCreate(
                [
                    'service_id' => $service->id,
                    'tier' => $tier,
                ],
                [
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'features' => $features,
                    'price_1m' => $item['price_1m'],
                    'price_3m' => $item['price_3m'],
                    'price_12m' => $item['price_12m'],
                    'is_active' => (bool) $item['is_active'],
                    'sort_order' => $sortOrder,
                ]
            );
        }

        CatalogCacheService::flushAll();

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('status', 'Đã cập nhật bảng giá các gói dịch vụ.');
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
        $defaults = [
            ServicePlan::TIER_BASIC => ['name' => 'Gói Basic', 'sort_order' => 1],
            ServicePlan::TIER_PRO => ['name' => 'Gói Pro', 'sort_order' => 2],
            ServicePlan::TIER_VIP => ['name' => 'Gói VIP', 'sort_order' => 3],
        ];

        foreach ($defaults as $tier => $meta) {
            ServicePlan::query()->firstOrCreate(
                [
                    'service_id' => $service->id,
                    'tier' => $tier,
                ],
                [
                    'name' => $meta['name'],
                    'description' => "Gói {$meta['name']} cho {$service->name}",
                    'features' => [
                        "Sử dụng {$service->name} ổn định",
                        'Bảo hành trọn thời hạn đăng ký',
                    ],
                    'price_1m' => null,
                    'price_3m' => null,
                    'price_12m' => null,
                    'is_active' => true,
                    'sort_order' => $meta['sort_order'],
                ]
            );
        }
    }
}
