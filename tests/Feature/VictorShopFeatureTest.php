<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VictorShopFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_active_categories_and_services_and_supports_search_and_filter(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertSee('VictorShop');
        $response->assertSee('ChatGPT');
        $response->assertSee('Antigravity');
        $response->assertSee('Google Flow Veo3 Ultra');
        $response->assertSee('Liên hệ');

        // Filter by category slug (English query param ?category=...)
        $filterResponse = $this->get('/?category=lap-trinh');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Cursor');
        $filterResponse->assertDontSee('Duolingo');

        // Search by service name
        $searchResponse = $this->get('/?q=ElevenLabs');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('ElevenLabs');
        $searchResponse->assertDontSee('Microsoft 365');
    }

    public function test_service_detail_page_displays_plans_formatted_prices_and_stock_badges(): void
    {
        $category = Category::query()->create([
            'name' => 'AI chat & API',
            'slug' => 'ai-chat-api',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $service = Service::query()->create([
            'category_id' => $category->id,
            'name' => 'ChatGPT',
            'slug' => 'chatgpt',
            'short_description' => 'Tài khoản ChatGPT Plus chính hãng',
            'is_active' => true,
        ]);

        ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_BASIC,
            'name' => 'Gói Basic',
            'price_1m' => 99000,
            'price_3m' => 270000,
            'price_12m' => 990000,
            'stock' => 74,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => 'Gói Pro',
            'price_1m' => 199000,
            'price_3m' => 550000,
            'price_12m' => 1990000,
            'stock' => null, // unlimited ∞
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_VIP,
            'name' => 'Gói VIP',
            'price_1m' => 500000,
            'price_3m' => null,
            'price_12m' => null,
            'stock' => 0, // out of stock
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $response = $this->get('/services/chatgpt');

        $response->assertStatus(200);
        $response->assertSee('ChatGPT');
        $response->assertSee('Gói Basic');
        $response->assertSee('Gói Pro');
        $response->assertSee('Gói VIP');
        $response->assertSee('99.000đ');
        $response->assertSee('199.000đ');
        $response->assertSee('Còn lại: 74');
        $response->assertSee('Còn hàng: ∞');
        $response->assertSee('Tạm hết hàng');
        $response->assertSee('Đặt trước qua Zalo');
    }

    public function test_go_zalo_records_lead_with_database_price_and_returns_correct_message(): void
    {
        Setting::setValue('zalo_phone', '0901809114');

        $category = Category::query()->create([
            'name' => 'Lập trình',
            'slug' => 'lap-trinh',
            'is_active' => true,
        ]);

        $service = Service::query()->create([
            'category_id' => $category->id,
            'name' => 'Cursor',
            'slug' => 'cursor',
            'is_active' => true,
        ]);

        $planWithPrice = ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => 'Gói Pro',
            'price_1m' => 150000,
            'price_3m' => 420000,
            'price_12m' => 1500000,
            'is_active' => true,
        ]);

        $planNullPrice = ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_VIP,
            'name' => 'Gói VIP',
            'price_1m' => null,
            'price_3m' => null,
            'price_12m' => null,
            'is_active' => true,
        ]);

        // 1. Click with priced plan (even if client sends a fake price parameter, server takes DB price)
        $response = $this->postJson('/go-zalo', [
            'service_id' => $service->id,
            'service_plan_id' => $planWithPrice->id,
            'duration' => 3,
            'price_at_click' => 1000, // tampered client value must be ignored
            'utm_source' => 'facebook',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'zalo_url' => 'https://zalo.me/0901809114',
                'zalo_phone' => '0901809114',
                'message' => 'Chào VictorShop, mình muốn mua Cursor gói Gói Pro 3 tháng, giá 420.000đ.',
            ]);

        $this->assertDatabaseHas('leads', [
            'service_id' => $service->id,
            'service_plan_id' => $planWithPrice->id,
            'duration_months' => 3,
            'price_at_click' => 420000,
            'utm_source' => 'facebook',
        ]);

        // 2. Click on plan without price (null) -> inquiry message
        $nullPriceResponse = $this->postJson('/go-zalo', [
            'service_id' => $service->id,
            'service_plan_id' => $planNullPrice->id,
            'duration' => 1,
        ]);

        $nullPriceResponse->assertStatus(200)
            ->assertJson([
                'zalo_url' => 'https://zalo.me/0901809114',
                'message' => 'Mình muốn hỏi giá Cursor',
            ]);

        // 3. Click on general Zalo button (header/footer/floating) without service
        $generalResponse = $this->postJson('/go-zalo', []);
        $generalResponse->assertStatus(200)
            ->assertJsonPath('zalo_url', 'https://zalo.me/0901809114');

        $this->assertSame(3, Lead::query()->count());
    }

    public function test_go_zalo_is_throttled_at_20_requests_per_minute_per_ip(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->postJson('/go-zalo')->assertStatus(200);
        }

        $this->postJson('/go-zalo')->assertStatus(429);
    }

    public function test_admin_authentication_and_middleware_protection(): void
    {
        // Guest redirected to admin login
        $this->get('/admin')->assertRedirect('/admin/login');

        // Non-admin user gets 403
        $normalUser = User::factory()->create([
            'email' => 'user@victorshop.vn',
            'password' => 'Secret123!',
            'is_admin' => false,
        ]);

        $this->actingAs($normalUser)
            ->get('/admin')
            ->assertStatus(403);

        // Non-admin cannot login via /admin/login
        auth()->logout();
        $this->post('/admin/login', [
            'email' => 'user@victorshop.vn',
            'password' => 'Secret123!',
        ])->assertSessionHasErrors('email');

        // Admin user can login and access dashboard
        $admin = User::factory()->admin()->create([
            'email' => 'admin@victorshop.vn',
            'password' => 'AdminPass123!',
        ]);

        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@victorshop.vn',
            'password' => 'AdminPass123!',
        ]);

        $loginResponse->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Tổng quan hoạt động');
    }

    public function test_admin_can_crud_services_upload_plan_images_update_stock_and_add_new_plans(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::query()->create([
            'name' => 'Thiết kế & chỉnh sửa',
            'slug' => 'thiet-ke-chinh-sua',
            'is_active' => true,
        ]);

        // 1. Create service with raster PNG logo
        $createResponse = $this->actingAs($admin)->post('/admin/services', [
            'category_id' => $category->id,
            'name' => 'Canva Pro Team',
            'slug' => 'canva-pro-team',
            'short_description' => 'Tài khoản Canva Pro chính chủ',
            'description' => 'Nâng cấp trực tiếp trên email của bạn.',
            'badge' => 'Hot',
            'sort_order' => 1,
            'is_active' => '1',
            'is_featured' => '1',
            'logo' => UploadedFile::fake()->image('canva.png', 120, 120),
        ]);

        $service = Service::query()->where('slug', 'canva-pro-team')->firstOrFail();
        $createResponse->assertRedirect(route('admin.services.edit', $service));
        $this->assertNotNull($service->logo_path);
        Storage::disk('public')->assertExists($service->logo_path);

        // Verify 1 default plan was auto-created (not forced into 3 Basic/Pro/VIP packages)
        $existingPlans = $service->plans()->ordered()->get();
        $this->assertCount(1, $existingPlans);

        // 2. Quick update plans: upload custom PNG image for plan 0, set stock=79, add dynamic plans
        $planUpdateResponse = $this->actingAs($admin)->put(route('admin.services.plans.update', $service), [
            'plans' => [
                0 => [
                    'id' => $existingPlans[0]->id,
                    'tier' => 'basic',
                    'name' => 'Canva Pro chính chủ 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Nâng cấp chính chủ',
                    'features_text' => "Mở khóa mẫu Pro\nBảo hành 1 tháng",
                    'price_1m' => '12000',
                    'price_3m' => '',
                    'price_12m' => '',
                    'stock' => '79',
                    'is_active' => '1',
                    'image' => UploadedFile::fake()->image('canva-plan-basic.png', 100, 100),
                ],
                1 => [
                    'tier' => 'pro',
                    'name' => 'Slot Canva Pro 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Canva Pro 1 năm',
                    'features_text' => "Brand Kit đầy đủ\n100GB lưu trữ",
                    'price_1m' => '99000',
                    'price_3m' => '',
                    'price_12m' => '99000',
                    'stock' => '', // null = unlimited ∞
                    'is_active' => '1',
                ],
                2 => [
                    'tier' => 'vip',
                    'name' => 'Admin 50 Slot Canva Pro NonProfit 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Canva Chủ Đội',
                    'features_text' => 'Quản lý 50 thành viên',
                    'price_1m' => '2300000',
                    'price_3m' => '',
                    'price_12m' => '2300000',
                    'stock' => '2',
                    'is_active' => '1',
                ],
                100 => [
                    'tier' => 'basic',
                    'name' => 'Slot Canva Education 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full',
                    'description' => 'Gói thêm mới',
                    'features_text' => 'Gói giáo dục 1 năm',
                    'price_1m' => '15000',
                    'stock' => '',
                    'is_active' => '1',
                ],
            ],
        ]);

        $planUpdateResponse->assertRedirect(route('admin.services.edit', $service));

        $updatedBasicPlan = $existingPlans[0]->fresh();
        $this->assertNotNull($updatedBasicPlan->image_path);
        $this->assertSame(79, $updatedBasicPlan->stock);
        Storage::disk('public')->assertExists($updatedBasicPlan->image_path);

        // Verify 4th plan was dynamically added
        $this->assertSame(4, $service->plans()->count());
        $this->assertDatabaseHas('service_plans', [
            'service_id' => $service->id,
            'name' => 'Slot Canva Education 1 năm BHF',
            'price_1m' => 15000,
            'stock' => null,
        ]);

        // Verify storefront reflects updated min price "Từ 12.000đ" and detail page shows stock & custom image
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Canva Pro Team')
            ->assertSee('Từ 12.000đ');

        $detailResponse = $this->get('/services/canva-pro-team');
        $detailResponse->assertStatus(200)
            ->assertSee('Canva Pro chính chủ 1 tháng BHF')
            ->assertSee('Còn lại: 79')
            ->assertSee('Còn hàng: ∞')
            ->assertSee('Còn lại: 2')
            ->assertSee($updatedBasicPlan->image_path);

        // 3. Delete service (soft delete)
        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertSoftDeleted('services', ['id' => $service->id]);
    }

    public function test_security_rejects_svg_upload_mismatched_order_plan_and_neutralizes_csv_formula_injection(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $category = Category::query()->create([
            'name' => 'Bảo mật',
            'slug' => 'bao-mat',
            'is_active' => true,
        ]);

        // 1. Uploading SVG file with embedded script must be rejected by image validation
        $svgUploadResponse = $this->actingAs($admin)->post('/admin/services', [
            'category_id' => $category->id,
            'name' => 'Test SVG Block',
            'sort_order' => 1,
            'is_active' => '1',
            'is_featured' => '0',
            'logo' => UploadedFile::fake()->create('xss.svg', 5, 'image/svg+xml'),
        ]);
        $svgUploadResponse->assertSessionHasErrors('logo');

        // 2. Order creation must reject a service_plan_id that belongs to another service
        $serviceA = Service::query()->create(['category_id' => $category->id, 'name' => 'Service A', 'slug' => 'service-a']);
        $serviceB = Service::query()->create(['category_id' => $category->id, 'name' => 'Service B', 'slug' => 'service-b']);
        $planOfB = ServicePlan::query()->create(['service_id' => $serviceB->id, 'tier' => 'pro', 'name' => 'Plan B']);

        $mismatchedOrderResponse = $this->actingAs($admin)->post('/admin/orders', [
            'customer_name' => 'Nguyen Van A',
            'customer_zalo' => '0901809114',
            'service_id' => $serviceA->id,
            'service_plan_id' => $planOfB->id,
            'duration_months' => 1,
            'price' => 100000,
            'status' => Order::STATUS_NEW,
        ]);
        $mismatchedOrderResponse->assertSessionHasErrors('service_plan_id');

        // 3. CSV export must neutralize Excel formula injection (e.g. =CMD|' /C calc'!A0)
        Order::query()->create([
            'customer_name' => '=CMD|"/C calc"!A0',
            'customer_zalo' => '+84901809114',
            'service_id' => $serviceA->id,
            'duration_months' => 1,
            'price' => 99000,
            'status' => Order::STATUS_NEW,
            'note' => '@SUM(1+1)',
        ]);

        $csvResponse = $this->actingAs($admin)->get('/admin/orders/export-csv');
        $csvResponse->assertStatus(200);
        $csvContent = $csvResponse->streamedContent();

        $this->assertStringContainsString("'=CMD|", $csvContent);
        $this->assertStringContainsString("'+84901809114", $csvContent);
        $this->assertStringContainsString("'@SUM(1+1)", $csvContent);
    }

    public function test_admin_can_manually_note_buyer_order_code_and_purchased_time_per_plan(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::query()->create([
            'name' => 'Thiết kế & chỉnh sửa',
            'slug' => 'thiet-ke-chinh-sua',
            'is_active' => true,
        ]);

        $service = Service::query()->create([
            'category_id' => $category->id,
            'name' => 'Adobe',
            'slug' => 'adobe',
            'is_active' => true,
        ]);

        $plan = ServicePlan::query()->create([
            'service_id' => $service->id,
            'tier' => ServicePlan::TIER_BASIC,
            'name' => 'Adobe All Apps 7 ngày',
            'duration_label' => '7 ngày',
            'warranty_label' => 'BHF',
            'price_1m' => 95000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 1. Log manual buyer with custom order code, purchased_at, note and auto stock decrement
        $response = $this->actingAs($admin)->post(route('admin.services.plans.orders.store', [$service, $plan]), [
            'code' => 'VS-ADOBE-001',
            'customer_name' => 'Anh Minh Zalo',
            'customer_zalo' => '0988776655',
            'purchased_at' => '2026-11-25T16:30',
            'price' => '95000',
            'note' => 'Đã nâng cấp mail minh@gmail.com',
            'decrement_stock' => '1',
        ]);

        $response->assertRedirect(route('admin.services.edit', $service).'#plan-buyers-'.$plan->id);

        $this->assertDatabaseHas('orders', [
            'code' => 'VS-ADOBE-001',
            'customer_name' => 'Anh Minh Zalo',
            'customer_zalo' => '0988776655',
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
            'price' => 95000,
            'note' => 'Đã nâng cấp mail minh@gmail.com',
        ]);

        // Verify plan stock decreased from 10 to 9
        $this->assertSame(9, $plan->fresh()->stock);

        // 2. Log manual buyer without order code (system auto-generates VS{YY}0001)
        $this->actingAs($admin)->post(route('admin.services.plans.orders.store', [$service, $plan]), [
            'code' => '',
            'customer_name' => 'Chị Lan',
            'purchased_at' => '2026-11-25T17:00',
            'decrement_stock' => '1',
        ]);

        $this->assertSame(2, $plan->orders()->count());
        $this->assertSame(8, $plan->fresh()->stock);

        // 3. Verify edit page renders the buyer history table inside the plan
        $this->actingAs($admin)
            ->get(route('admin.services.edit', $service))
            ->assertStatus(200)
            ->assertSee('VS-ADOBE-001')
            ->assertSee('Anh Minh Zalo')
            ->assertSee('Đã nâng cấp mail minh@gmail.com')
            ->assertSee('Chị Lan');
    }

    public function test_inactive_categories_services_and_plans_are_hidden_and_blocked_from_go_zalo(): void
    {
        $activeCategory = Category::query()->create([
            'name' => 'Active Category',
            'slug' => 'active-category',
            'is_active' => true,
        ]);

        $inactiveCategory = Category::query()->create([
            'name' => 'Hidden Category',
            'slug' => 'hidden-category',
            'is_active' => false,
        ]);

        // Service inside an inactive category must not appear on homepage or detail page
        $serviceInInactiveCat = Service::query()->create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Secret Service In Hidden Cat',
            'slug' => 'secret-service-hidden-cat',
            'is_active' => true,
        ]);

        $inactiveService = Service::query()->create([
            'category_id' => $activeCategory->id,
            'name' => 'Disabled Service',
            'slug' => 'disabled-service',
            'is_active' => false,
        ]);

        $activeService = Service::query()->create([
            'category_id' => $activeCategory->id,
            'name' => 'Public Service',
            'slug' => 'public-service',
            'is_active' => true,
        ]);

        $inactivePlan = ServicePlan::query()->create([
            'service_id' => $activeService->id,
            'tier' => ServicePlan::TIER_BASIC,
            'name' => 'Hidden Plan 50k',
            'price_1m' => 50000,
            'is_active' => false,
        ]);

        $activePlan = ServicePlan::query()->create([
            'service_id' => $activeService->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => 'Visible Plan 150k',
            'price_1m' => 150000,
            'is_active' => true,
        ]);

        // Homepage must only show Public Service with starting price from activePlan (150.000đ, not 50.000đ)
        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('Public Service')
            ->assertSee('Từ 150.000đ')
            ->assertDontSee('Từ 50.000đ')
            ->assertDontSee('Hidden Category')
            ->assertDontSee('Secret Service In Hidden Cat')
            ->assertDontSee('Disabled Service');

        // Detail pages for inactive service or service in inactive category must return 404
        $this->get('/services/disabled-service')->assertStatus(404);
        $this->get('/services/secret-service-hidden-cat')->assertStatus(404);

        // Detail page for active service must hide inactive plan
        $this->get('/services/public-service')
            ->assertStatus(200)
            ->assertSee('Visible Plan 150k')
            ->assertDontSee('Hidden Plan 50k');

        // POST /go-zalo must reject inactive service_plan_id or mismatched service_id/service_plan_id with 422
        $this->postJson('/go-zalo', [
            'service_id' => $activeService->id,
            'service_plan_id' => $inactivePlan->id,
        ])->assertStatus(422);

        $this->postJson('/go-zalo', [
            'service_id' => $serviceInInactiveCat->id,
            'service_plan_id' => $activePlan->id,
        ])->assertStatus(422);
    }

    public function test_idor_protection_in_update_plans_and_legacy_301_redirects_and_dashboard_revenue(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::query()->create([
            'name' => 'AI',
            'slug' => 'ai',
            'is_active' => true,
        ]);

        $serviceA = Service::query()->create(['category_id' => $category->id, 'name' => 'Service A', 'slug' => 'service-a']);
        $serviceB = Service::query()->create(['category_id' => $category->id, 'name' => 'Service B', 'slug' => 'service-b']);
        $planB = ServicePlan::query()->create([
            'service_id' => $serviceB->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => 'Original Plan B',
            'price_1m' => 200000,
        ]);

        // 1. Attempting to pass Service B's plan ID into Service A's bulk update must fail validation (422 / session error)
        $idorResponse = $this->actingAs($admin)->put(route('admin.services.plans.update', $serviceA), [
            'plans' => [
                0 => [
                    'id' => $planB->id,
                    'tier' => 'pro',
                    'name' => 'Hacked Plan B',
                    'price_1m' => '1000',
                    'is_active' => '1',
                ],
            ],
        ]);
        $idorResponse->assertSessionHasErrors('plans.0.id');
        $this->assertSame('Original Plan B', $planB->fresh()->name);

        // 2. Dashboard revenue calculation only sums paid and delivered orders, excluding new/contacted/cancelled
        Order::query()->create([
            'customer_name' => 'Buyer 1',
            'customer_zalo' => '0901111111',
            'service_id' => $serviceA->id,
            'duration_months' => 1,
            'price' => 150000,
            'status' => Order::STATUS_DELIVERED,
        ]);
        Order::query()->create([
            'customer_name' => 'Buyer 2',
            'customer_zalo' => '0902222222',
            'service_id' => $serviceA->id,
            'duration_months' => 1,
            'price' => 250000,
            'status' => Order::STATUS_PAID,
        ]);
        Order::query()->create([
            'customer_name' => 'Cancelled Buyer',
            'customer_zalo' => '0903333333',
            'service_id' => $serviceA->id,
            'duration_months' => 1,
            'price' => 999000,
            'status' => Order::STATUS_CANCELLED,
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('400.000đ')
            ->assertSee('Đã hoàn tất: 2 đơn')
            ->assertHeader('Content-Security-Policy');

        // 3. Legacy Vietnamese URLs must 301-redirect to English URLs
        $this->get('/quan-tri')->assertRedirect('/admin');
        $this->get('/quan-tri/dang-nhap')->assertRedirect('/admin/login');
        $this->get('/quan-tri/services')->assertRedirect('/admin/services');
        $this->get('/dich-vu/service-a')->assertRedirect('/services/service-a');
        $this->get('/chinh-sach-bao-hanh')->assertRedirect('/warranty-policy');
        $this->get('/?nhom=ai')->assertRedirect(route('home', ['category' => 'ai']));
    }

    public function test_running_database_seeder_again_never_overwrites_admin_modified_services_plans_or_settings(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Admin modifies ChatGPT plans, changes Setting zalo_phone, and deletes Cursor
        $chatgpt = Service::query()->where('slug', 'chatgpt')->firstOrFail();
        $chatgpt->update(['name' => 'ChatGPT Custom Admin Name']);
        $chatgpt->plans()->delete();
        ServicePlan::query()->create([
            'service_id' => $chatgpt->id,
            'tier' => ServicePlan::TIER_PRO,
            'name' => 'ChatGPT Plus Custom 219k',
            'price_1m' => 219000,
            'stock' => 15,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $cursor = Service::query()->where('slug', 'cursor')->firstOrFail();
        $cursor->delete();

        Setting::setValue('zalo_phone', '0988888888');

        // 2. Re-run DatabaseSeeder (simulating accidental php artisan db:seed)
        $this->seed(DatabaseSeeder::class);

        // 3. Verify none of the Admin's changes were overwritten or resurrected
        $chatgptFresh = Service::query()->where('slug', 'chatgpt')->firstOrFail();
        $this->assertSame('ChatGPT Custom Admin Name', $chatgptFresh->name);
        $this->assertSame(1, $chatgptFresh->plans()->count());
        $this->assertSame('ChatGPT Plus Custom 219k', $chatgptFresh->plans()->first()->name);
        $this->assertSame(219000, $chatgptFresh->plans()->first()->price_1m);

        $this->assertSoftDeleted('services', ['id' => $cursor->id]);
        $this->assertSame('0988888888', Setting::getValue('zalo_phone'));
    }

    public function test_public_order_lookup_finds_order_by_code_or_phone_and_masks_sensitive_data(): void
    {
        $category = Category::query()->create(['name' => 'Thiết kế', 'slug' => 'thiet-ke', 'is_active' => true]);
        $service = Service::query()->create(['category_id' => $category->id, 'name' => 'Adobe', 'slug' => 'adobe', 'is_active' => true]);
        $plan = ServicePlan::query()->create([
            'service_id' => $service->id,
            'name' => 'Adobe All Apps 30 ngày',
            'duration_label' => '30 ngày',
            'warranty_label' => 'BHF',
            'price_1m' => 250000,
            'is_active' => true,
        ]);

        Order::query()->create([
            'code' => 'VS269999',
            'customer_name' => 'Nguyễn Văn Minh',
            'customer_zalo' => '0987654321',
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
            'duration_months' => 1,
            'price' => 250000,
            'status' => Order::STATUS_DELIVERED,
            'purchased_at' => now()->subDays(5),
            'note' => 'SECRET_ADMIN_PASSWORD_NOTE_123',
        ]);

        // 1. Lookup by Order Code
        $byCode = $this->get('/order-lookup?q=VS269999');
        $byCode->assertStatus(200)
            ->assertSee('VS269999')
            ->assertSee('Adobe All Apps 30 ngày')
            ->assertSee('Đang trong hạn bảo hành')
            ->assertSee('098****321')
            ->assertDontSee('0987654321')
            ->assertDontSee('SECRET_ADMIN_PASSWORD_NOTE_123');

        // 2. Lookup by full Zalo Phone
        $byPhone = $this->get('/order-lookup?q=0987654321');
        $byPhone->assertStatus(200)
            ->assertSee('VS269999')
            ->assertDontSee('SECRET_ADMIN_PASSWORD_NOTE_123');

        // 3. Short partial query must not leak orders
        $shortQuery = $this->get('/order-lookup?q=098');
        $shortQuery->assertStatus(200)
            ->assertDontSee('VS269999')
            ->assertSee('Vui lòng nhập đầy đủ Mã đơn hàng');

        // 4. Service detail page renders the terminology glossary and Zalo modal
        $this->get('/services/adobe')
            ->assertStatus(200)
            ->assertSee('Giải thích nhanh các ký hiệu trên gói dịch vụ')
            ->assertSee('vs-zalo-modal');
    }
}
