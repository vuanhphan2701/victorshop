<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Setting;
use App\Services\CatalogCacheService;
use App\Services\ZaloLeadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class VictorShopBusinessLogicUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_plan_stock_states_and_atomic_safe_decrement(): void
    {
        $category = Category::query()->create(['name' => 'Design', 'is_active' => true]);
        $service = Service::query()->create(['category_id' => $category->id, 'name' => 'Adobe', 'is_active' => true]);

        // 1. Unlimited stock (null)
        $unlimitedPlan = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Unlimited Plan',
            'stock' => null,
        ]);
        $this->assertFalse($unlimitedPlan->isOutOfStock());
        $this->assertSame('Còn hàng: ∞', $unlimitedPlan->stock_display);
        $this->assertFalse($unlimitedPlan->safeDecrementStock());
        $this->assertNull($unlimitedPlan->fresh()->stock);

        // 2. Finite stock (stock = 1 -> decrements to 0 -> cannot decrement below 0)
        $finitePlan = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Finite Plan',
            'stock' => 1,
        ]);
        $this->assertFalse($finitePlan->isOutOfStock());
        $this->assertSame('Còn lại: 1', $finitePlan->stock_display);

        // First decrement succeeds (1 -> 0)
        $this->assertTrue($finitePlan->safeDecrementStock());
        $this->assertSame(0, $finitePlan->fresh()->stock);
        $this->assertTrue($finitePlan->fresh()->isOutOfStock());
        $this->assertSame('Tạm hết hàng', $finitePlan->fresh()->stock_display);

        // Second decrement when stock is already 0 must return false and never go negative (-1)
        $this->assertFalse($finitePlan->safeDecrementStock());
        $this->assertSame(0, $finitePlan->fresh()->stock);
    }

    public function test_service_plan_price_resolution_and_formatting_edge_cases(): void
    {
        $category = Category::query()->create(['name' => 'AI', 'is_active' => true]);
        $service = Service::query()->create(['category_id' => $category->id, 'name' => 'ChatGPT', 'is_active' => true]);

        // Plan with only 3m price set (1m is null)
        $planOnly3m = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Code Go 3 tháng',
            'price_1m' => null,
            'price_3m' => 99000,
            'price_12m' => null,
        ]);

        $this->assertSame(99000, $planOnly3m->primary_price);
        $this->assertSame('99.000đ', $planOnly3m->formatted_primary_price);
        // Requesting duration=1 when price_1m is null falls back safely to primary_price
        $this->assertSame(99000, $planOnly3m->getPriceForDuration(1));
        $this->assertSame(99000, $planOnly3m->getPriceForDuration(3));

        // Plan with all null/zero prices -> "Liên hệ"
        $contactPlan = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Enterprise Custom',
            'price_1m' => 0,
            'price_3m' => null,
            'price_12m' => null,
        ]);

        $this->assertNull($contactPlan->primary_price);
        $this->assertSame('Liên hệ', $contactPlan->formatted_primary_price);
        $this->assertSame('Liên hệ', ServicePlan::formatVnd(null));
        $this->assertSame('Liên hệ', ServicePlan::formatVnd(0));
        $this->assertSame('Liên hệ', ServicePlan::formatVnd(-5000));
    }

    public function test_service_min_price_calculation_ignores_inactive_and_zero_price_plans(): void
    {
        $category = Category::query()->create(['name' => 'Coding', 'is_active' => true]);
        $service = Service::query()->create(['category_id' => $category->id, 'name' => 'Cursor', 'is_active' => true]);

        // Inactive cheap plan (must be ignored!)
        ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Hidden 10k Plan',
            'price_1m' => 10000,
            'is_active' => false,
        ]);

        // Active contact-only plan (null price, must be ignored in min calculation)
        ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Contact Plan',
            'price_1m' => null,
            'is_active' => true,
        ]);

        // Active 199k plan
        $plan199 = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Active 199k',
            'price_1m' => 199000,
            'is_active' => true,
        ]);

        // Active 299k plan
        $plan299 = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Active 299k',
            'price_1m' => 299000,
            'is_active' => true,
        ]);

        $this->assertSame(199000, $service->fresh()->min_price);
        $this->assertSame('Từ 199.000đ', $service->fresh()->formatted_min_price);

        // If all priced plans become inactive, min_price becomes null ("Liên hệ")
        $plan199->update(['is_active' => false]);
        $plan299->update(['is_active' => false]);

        $this->assertNull($service->fresh()->min_price);
        $this->assertSame('Liên hệ', $service->fresh()->formatted_min_price);
    }

    public function test_service_plan_image_url_falls_back_to_parent_service_even_when_lazy_loaded(): void
    {
        $category = Category::query()->create(['name' => 'Media', 'is_active' => true]);
        $service = Service::query()->create([
            'category_id' => $category->id,
            'name' => 'Canva',
            'logo_path' => 'logos/canva.png',
            'is_active' => true,
        ]);

        $planWithoutOwnImage = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Canva Pro 1 tháng',
            'image_path' => null,
        ]);

        // Fetch fresh without eager loading 'service' relation
        $freshPlan = ServicePlan::query()->findOrFail($planWithoutOwnImage->id);
        $this->assertFalse($freshPlan->relationLoaded('service'));
        $this->assertStringEndsWith('/storage/logos/canva.png', (string) $freshPlan->image_url);

        // When plan has its own image_path, it takes precedence over service logo
        $freshPlan->update(['image_path' => 'plan-logos/custom-canva.png']);
        $this->assertStringEndsWith('/storage/plan-logos/custom-canva.png', (string) $freshPlan->fresh()->image_url);
    }

    public function test_order_unique_code_generation_handles_custom_codes_and_soft_deleted_orders(): void
    {
        $category = Category::query()->create(['name' => 'AI', 'is_active' => true]);
        $service = Service::query()->create(['category_id' => $category->id, 'name' => 'ChatGPT', 'is_active' => true]);
        $prefix = 'VS'.date('y');

        // 1. Auto-generated first order code: VS{YY}0001
        $order1 = Order::query()->create([
            'customer_name' => 'Khach 1',
            'customer_zalo' => '0901111111',
            'service_id' => $service->id,
            'duration_months' => 1,
            'price' => 100000,
            'status' => Order::STATUS_NEW,
        ]);
        $this->assertSame($prefix.'0001', $order1->code);

        // 2. Admin manually creates an order with custom non-numeric code (e.g. "CUSTOM-VIP-99")
        $customOrder = Order::query()->create([
            'code' => 'CUSTOM-VIP-99',
            'customer_name' => 'Khach VIP',
            'customer_zalo' => '0902222222',
            'service_id' => $service->id,
            'duration_months' => 1,
            'price' => 500000,
            'status' => Order::STATUS_DELIVERED,
        ]);
        $this->assertSame('CUSTOM-VIP-99', $customOrder->code);

        // 3. Soft-delete order 1 (VS{YY}0001) and create a new auto-code order -> must be VS{YY}0002 (never collide with soft-deleted VS{YY}0001)
        $order1->delete();

        $order3 = Order::query()->create([
            'customer_name' => 'Khach 3',
            'customer_zalo' => '0903333333',
            'service_id' => $service->id,
            'duration_months' => 1,
            'price' => 200000,
            'status' => Order::STATUS_NEW,
        ]);
        $this->assertSame($prefix.'0002', $order3->code);
    }

    public function test_category_and_service_slug_generation_handles_duplicates_and_special_characters(): void
    {
        $cat1 = Category::query()->create(['name' => 'AI & Lập Trình']);
        $cat2 = Category::query()->create(['name' => 'AI & Lập Trình']);
        $catSymbols = Category::query()->create(['name' => '!!! ???']);

        $this->assertSame('ai-lap-trinh', $cat1->slug);
        $this->assertSame('ai-lap-trinh-2', $cat2->slug);
        $this->assertSame('nhom-dich-vu', $catSymbols->slug);

        $srv1 = Service::query()->create(['category_id' => $cat1->id, 'name' => 'ChatGPT Plus']);
        $srv1->delete(); // soft-deleted

        // Creating another service with the same name must not collide with soft-deleted slug
        $srv2 = Service::query()->create(['category_id' => $cat1->id, 'name' => 'ChatGPT Plus']);
        $this->assertSame('chatgpt-plus', $srv1->slug);
        $this->assertSame('chatgpt-plus-2', $srv2->slug);
    }

    public function test_zalo_lead_service_ignores_inactive_categories_and_sanitizes_phone_and_headers(): void
    {
        Setting::setValue('zalo_phone', '+84 (901) 809-114');

        $inactiveCategory = Category::query()->create(['name' => 'Hidden Cat', 'is_active' => false]);
        $serviceInHiddenCat = Service::query()->create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Hidden Service',
            'is_active' => true,
        ]);
        $planInHiddenCat = ServicePlan::query()->create([
            'service_id' => $serviceInHiddenCat->id,
            'name' => 'Hidden Plan',
            'price_1m' => 100000,
            'is_active' => true,
        ]);

        $zaloService = app(ZaloLeadService::class);
        $request = Request::create('/go-zalo', 'POST', [], [], [], [
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_USER_AGENT' => str_repeat('A', 1500), // overly long user-agent
        ]);

        // Even if someone calls ZaloLeadService with a plan belonging to an inactive category, it must not leak the hidden service/plan
        $payload = $zaloService->recordAndBuildPayload([
            'service_id' => $serviceInHiddenCat->id,
            'service_plan_id' => $planInHiddenCat->id,
            'duration' => 1,
        ], $request);

        $this->assertSame('84901809114', $payload['zalo_phone']);
        $this->assertSame('https://zalo.me/84901809114', $payload['zalo_url']);
        $this->assertSame('Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.', $payload['message']);

        // Verify CatalogCacheService cache invalidation
        $cacheService = app(CatalogCacheService::class);
        $this->assertCount(0, $cacheService->getAllActiveServices());
    }
}
