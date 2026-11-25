<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\ServicePlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryAndServiceSeeder extends Seeder
{
    /**
     * Seed 7 categories, 65 digital services with authentic local PNG brand logos,
     * and concise, non-repetitive package details from the user's screenshots.
     */
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'AI chat & API',
                'icon' => 'cpu',
                'services' => [
                    'ChatGPT',
                    'Claude Official',
                    'API Claude',
                    'API Codex',
                    'API Deepseek',
                    'API Gemini',
                    'Grok',
                    'Perplexity',
                    'Qwen',
                    'Manus',
                    'Minimax',
                    'GenSpark',
                    'Kiro',
                    'Wispr Flow',
                ],
            ],
            [
                'name' => 'AI tạo ảnh, video, âm thanh',
                'icon' => 'film',
                'services' => [
                    'Higgsfield',
                    'Kling',
                    'Runway',
                    'Dreamina',
                    'Seedance',
                    'Tool Veo3',
                    'Google Flow Veo3 Ultra',
                    'HeyGen',
                    'ElevenLabs',
                    'Krea',
                    'OpenArt',
                    'Leonardo AI',
                    'Pippit AI',
                    'Muse AI',
                    'Xingtu',
                    'Freepik',
                ],
            ],
            [
                'name' => 'Thiết kế & chỉnh sửa',
                'icon' => 'pen-tool',
                'services' => [
                    'Adobe',
                    'Canva',
                    'Figma',
                    'Framer',
                    'Capcut',
                    'Alight Motion',
                    'Wink',
                    'Meitu',
                    'picsart',
                    'AutoDesk',
                ],
            ],
            [
                'name' => 'Lập trình',
                'icon' => 'code',
                'services' => [
                    'Cursor',
                    'Antigravity',
                    'JetBrains',
                    'Replit',
                    'Lovable',
                ],
            ],
            [
                'name' => 'Văn phòng & năng suất',
                'icon' => 'briefcase',
                'services' => [
                    'Microsoft 365',
                    'Notion',
                    'Gamma',
                    'Gmail',
                    'Outlook',
                    'Zoom',
                    'Google One',
                    'SCRIBD',
                    'linkedin',
                ],
            ],
            [
                'name' => 'Học tập & giải trí',
                'icon' => 'play-circle',
                'services' => [
                    'Duolingo',
                    'Quizlet',
                    'Spotify',
                    'Youtube',
                    'NetFlix',
                    'Amazon Prime',
                    'Locket',
                ],
            ],
            [
                'name' => 'Mạng xã hội & khác',
                'icon' => 'globe',
                'services' => [
                    'Facebook',
                    'GPM',
                    'VPN & Proxy',
                    'MB Bank',
                ],
            ],
        ];

        $featuredNames = [
            'ChatGPT',
            'Claude Official',
            'Cursor',
            'Antigravity',
            'Canva',
            'Adobe',
            'Capcut',
            'AutoDesk',
            'Dreamina',
            'Duolingo',
            'Youtube',
            'NetFlix',
            'Microsoft 365',
            'Google Flow Veo3 Ultra',
            'ElevenLabs',
        ];

        $customPlansBySlug = $this->getCustomPlansFromScreenshots();

        $logosDir = storage_path('app/public/logos');
        if (! File::isDirectory($logosDir)) {
            File::makeDirectory($logosDir, 0755, true);
        }

        foreach ($catalog as $catIndex => $categoryData) {
            $categorySlug = Str::slug($categoryData['name']);

            $category = Category::query()->updateOrCreate(
                ['slug' => $categorySlug],
                [
                    'name' => $categoryData['name'],
                    'icon' => $categoryData['icon'],
                    'sort_order' => $catIndex + 1,
                    'is_active' => true,
                ]
            );

            foreach ($categoryData['services'] as $srvIndex => $serviceName) {
                $serviceSlug = Str::slug($serviceName);
                $isFeatured = in_array($serviceName, $featuredNames, true);

                // Prefer real brand PNG logo stored in storage/app/public/logos/{slug}.png
                $pngRelativePath = "logos/{$serviceSlug}.png";
                $logoRelativePath = File::exists(storage_path('app/public/'.$pngRelativePath))
                    ? $pngRelativePath
                    : null;

                $service = Service::withTrashed()->updateOrCreate(
                    ['slug' => $serviceSlug],
                    [
                        'category_id' => $category->id,
                        'name' => $serviceName,
                        'logo_path' => $logoRelativePath,
                        'short_description' => "Tài khoản & gói dịch vụ {$serviceName} chính hãng, nhận nhanh qua Zalo.",
                        'description' => "Cung cấp các gói {$serviceName} đa dạng thời hạn cho cá nhân và đội nhóm.\n- Kích hoạt hoặc bàn giao nhanh trong ngày.\n- Bảo hành đúng theo chính sách ghi trên từng gói.\n- Hỗ trợ trực tiếp qua Zalo 0901809114.",
                        'badge' => isset($customPlansBySlug[$serviceSlug]) ? 'Sẵn hàng' : ($isFeatured ? 'Phổ biến' : null),
                        'sort_order' => $srvIndex + 1,
                        'is_active' => true,
                        'is_featured' => $isFeatured,
                        'deleted_at' => null,
                    ]
                );

                $service->plans()->delete();

                $plans = $customPlansBySlug[$serviceSlug] ?? $this->getDefaultPlansForService($serviceName);

                foreach ($plans as $idx => $planData) {
                    ServicePlan::query()->create([
                        'service_id' => $service->id,
                        'tier' => $planData['tier'] ?? ServicePlan::TIER_PRO,
                        'name' => $planData['name'],
                        'image_path' => $planData['image_path'] ?? null,
                        'duration_label' => $planData['duration_label'] ?? null,
                        'warranty_label' => $planData['warranty_label'] ?? null,
                        'description' => $planData['description'] ?? null,
                        'features' => $planData['features'] ?? [],
                        'price_1m' => $planData['price_1m'] ?? null,
                        'price_3m' => $planData['price_3m'] ?? null,
                        'price_12m' => $planData['price_12m'] ?? null,
                        'stock' => array_key_exists('stock', $planData) ? $planData['stock'] : null,
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }
    }

    /**
     * Concise, non-repetitive packages & prices extracted from the user's screenshots.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    protected function getCustomPlansFromScreenshots(): array
    {
        return [
            // 1. Adobe (7 packages)
            'adobe' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Adobe All Apps 7 ngày',
                    'duration_label' => '7 ngày',
                    'warranty_label' => 'BHF',
                    'features' => ['Trọn bộ ứng dụng Adobe Creative Cloud'],
                    'price_1m' => 95000,
                    'stock' => 74,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Adobe All Apps 14 ngày',
                    'duration_label' => '14 ngày',
                    'warranty_label' => 'BHF',
                    'features' => ['Trọn bộ ứng dụng Adobe Creative Cloud'],
                    'price_1m' => 150000,
                    'stock' => 42,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Adobe All Apps 30 ngày',
                    'duration_label' => '30 ngày',
                    'warranty_label' => 'BHF',
                    'features' => ['Mở khóa toàn bộ Photoshop, Illustrator, Premiere...'],
                    'price_1m' => 250000,
                    'stock' => 25,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot Adobe All Apps 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Nâng cấp theo Slot chính hãng ổn định'],
                    'price_1m' => 270000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Adobe All Apps ByPass 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Gói ByPass tiết kiệm sử dụng trên PC'],
                    'price_1m' => 155000,
                    'stock' => 42,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Adobe Cloud Pro All Apps 4 tháng (BH 2T)',
                    'duration_label' => '4 tháng',
                    'warranty_label' => 'BH 2 tháng',
                    'features' => ['Tài khoản Cloud Pro All Apps cao cấp'],
                    'price_1m' => 700000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Adobe Cloud Pro All Apps 4 tháng (BHF)',
                    'duration_label' => '4 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Tài khoản Cloud Pro All Apps bảo hành trọn 4 tháng'],
                    'price_1m' => 900000,
                    'stock' => 4,
                ],
            ],

            // 2. Cursor (3 packages)
            'cursor' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'API Cursor Pro 2600 Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Hạn mức 2.600 Credits sử dụng trong tháng'],
                    'price_1m' => 199000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'API Cursor Pro 400 Credits/ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Làm mới 400 Credits mỗi ngày suốt 1 tháng'],
                    'price_1m' => 299000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'API Cursor Pro 6500 Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Hạn mức lớn 6.500 Credits cho lập trình cường độ cao'],
                    'price_1m' => 299000,
                    'stock' => 1,
                ],
            ],

            // 3. AutoDesk (3 packages)
            'autodesk' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Autodesk Full Apps Bản quyền 1 năm',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'BHF',
                    'features' => ['Trọn bộ AutoCAD, Revit, 3ds Max, Maya...'],
                    'price_1m' => 59000,
                    'price_12m' => 59000,
                    'stock' => 173,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Nâng Cấp Autodesk 1 App 3 năm',
                    'duration_label' => '3 năm',
                    'warranty_label' => 'BH 1 năm',
                    'features' => ['Nâng cấp chính chủ 1 ứng dụng Autodesk tự chọn'],
                    'price_1m' => 99000,
                    'price_12m' => 99000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Nâng Cấp Autodesk Full Apps 3 năm',
                    'duration_label' => '3 năm',
                    'warranty_label' => 'BH 1 năm',
                    'features' => ['Nâng cấp chính chủ trọn bộ ứng dụng Autodesk'],
                    'price_1m' => 139000,
                    'price_12m' => 139000,
                    'stock' => null,
                ],
            ],

            // 4. Canva (7 packages)
            'canva' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Canva Pro chính chủ 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Nâng cấp trực tiếp trên email của bạn'],
                    'price_1m' => 12000,
                    'stock' => 79,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Slot Canva Pro 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Tham gia đội mở khóa đầy đủ kho mẫu & xóa nền Pro'],
                    'price_1m' => 12000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Slot Canva Education 1 năm',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'BHF',
                    'features' => ['Gói Giáo dục tiết kiệm, sử dụng ổn định 12 tháng'],
                    'price_1m' => 15000,
                    'price_12m' => 15000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot Canva Pro 1 năm',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'BHF',
                    'features' => ['Đầy đủ tính năng Canva Pro & AI Magic Studio'],
                    'price_1m' => 99000,
                    'price_12m' => 99000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Admin 100 Slot Canva Business 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Tài khoản Admin chủ đội mời tối đa 100 thành viên'],
                    'price_1m' => 35000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Admin 50 Slot Canva Pro Vĩnh viễn',
                    'duration_label' => 'Vĩnh viễn',
                    'warranty_label' => 'BH 7 ngày',
                    'features' => ['Quyền Admin chủ đội mời 50 Slot Canva Pro'],
                    'price_1m' => 890000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Admin 50 Slot Canva Pro NonProfit 1 năm',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'BHF',
                    'features' => ['Quyền Admin quản lý 50 Slot Canva Pro NonProfit'],
                    'price_1m' => 2300000,
                    'price_12m' => 2300000,
                    'stock' => 2,
                ],
            ],

            // 5. Capcut (4 packages)
            'capcut' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Capcut Pro 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Dùng trên Điện thoại & Máy tính, mở khóa hiệu ứng Pro'],
                    'price_1m' => 50000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Capcut Pro 3 tháng',
                    'duration_label' => '3 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Đầy đủ hiệu ứng, phụ đề tự động & xóa nền Pro'],
                    'price_1m' => 180000,
                    'price_3m' => 180000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Capcut Pro 6 tháng',
                    'duration_label' => '6 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Đầy đủ tính năng Capcut Pro & lưu trữ đám mây'],
                    'price_1m' => 250000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Capcut Pro 12 tháng',
                    'duration_label' => '12 tháng',
                    'warranty_label' => 'BHF',
                    'features' => ['Gói năm tiết kiệm nhất cho nhà sáng tạo nội dung'],
                    'price_1m' => 370000,
                    'price_12m' => 370000,
                    'stock' => 3,
                ],
            ],

            // 6. ChatGPT (8 packages)
            'chatgpt' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'OTP Ver Codex/GPT',
                    'duration_label' => '1 lượt',
                    'warranty_label' => 'Nhận mã ngay',
                    'features' => ['Hỗ trợ nhận mã OTP xác thực Codex / ChatGPT'],
                    'price_1m' => 9000,
                    'stock' => 611,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'ChatGPT Offer Trial Plus 1 tháng (G Pay)',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Kích hoạt G Pay',
                    'features' => ['Trải nghiệm ChatGPT Plus qua Offer Trial'],
                    'price_1m' => 12000,
                    'stock' => 1592,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Code Chatgpt Go 3 tháng',
                    'duration_label' => '3 tháng',
                    'warranty_label' => 'BH 24H',
                    'features' => ['Mã code kích hoạt gói ChatGPT Go'],
                    'price_1m' => 99000,
                    'price_3m' => 99000,
                    'stock' => 18,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'ChatGPT Plus 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Tài khoản nâng cấp sẵn Plus, mở khóa mô hình mới nhất'],
                    'price_1m' => 120000,
                    'stock' => 15,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot ChatGPT Business 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 1 ngày',
                    'features' => ['Tham gia workspace Business riêng tư, hạn mức cao'],
                    'price_1m' => 300000,
                    'stock' => null,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'ChatGPT Business 125$ Plan 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Gói Business 125$ Plan chính hãng cho đội nhóm'],
                    'price_1m' => 900000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'ChatGPT Pro 200$ - 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH Login',
                    'features' => ['Gói 200$/tháng cao cấp nhất, không giới hạn o1/o3 Pro'],
                    'price_1m' => 2100000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'ChatGPT Pro 500$ - 1 tháng',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'KBH',
                    'features' => ['Tài khoản ChatGPT Pro 500$ hạn mức cực lớn'],
                    'price_1m' => 3100000,
                    'stock' => 1,
                ],
            ],

            // 7. Dreamina (6 packages)
            'dreamina' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Dreamina Basic 4,7K Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Có sẵn 4.700 Credits tạo ảnh & video AI'],
                    'price_1m' => 125000,
                    'stock' => 4,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina Advanced 8,6K Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Có sẵn 8.600 Credits gói Advanced'],
                    'price_1m' => 750000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina US 8K6 Credits 7 ngày',
                    'duration_label' => '7 ngày',
                    'warranty_label' => 'Tài khoản US',
                    'features' => ['Tài khoản vùng US có sẵn 8.600 Credits'],
                    'price_1m' => 770000,
                    'stock' => 4,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina Advanced 53,4K Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Hạn mức 53.400 Credits tốc độ render ưu tiên'],
                    'price_1m' => 1750000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Dreamina 59K Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Hạn mức lớn 59.000 Credits cho studio'],
                    'price_1m' => 3500000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Dreamina 64K Credits',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'BH 15 ngày',
                    'features' => ['Hạn mức 64.000 Credits kèm bảo hành dài 15 ngày'],
                    'price_1m' => 3800000,
                    'stock' => 3,
                ],
            ],

            // 8. Duolingo (1 package)
            'duolingo' => [
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Redeem Duolingo Super 1 năm',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'BH 3 ngày',
                    'features' => ['Trái tim vô hạn, không quảng cáo, luyện tập lỗi sai'],
                    'price_1m' => 30000,
                    'price_12m' => 30000,
                    'stock' => 1,
                ],
            ],
        ];
    }

    /**
     * Concise default 3 plans for services whose prices are not entered yet.
     *
     * @return list<array<string, mixed>>
     */
    protected function getDefaultPlansForService(string $serviceName): array
    {
        return [
            [
                'tier' => ServicePlan::TIER_BASIC,
                'name' => 'Gói Basic',
                'duration_label' => '1 / 3 / 12 tháng',
                'warranty_label' => 'BHF',
                'features' => [
                    "Đầy đủ tính năng cơ bản của {$serviceName}",
                    'Nhận tài khoản nhanh qua Zalo trong ngày',
                ],
                'price_1m' => null,
                'price_3m' => null,
                'price_12m' => null,
                'stock' => null,
            ],
            [
                'tier' => ServicePlan::TIER_PRO,
                'name' => 'Gói Pro',
                'duration_label' => '1 / 3 / 12 tháng',
                'warranty_label' => 'BH 1 đổi 1',
                'features' => [
                    "Mở khóa toàn bộ tính năng Pro của {$serviceName}",
                    'Tài khoản riêng tư, hoạt động ổn định',
                ],
                'price_1m' => null,
                'price_3m' => null,
                'price_12m' => null,
                'stock' => null,
            ],
            [
                'tier' => ServicePlan::TIER_VIP,
                'name' => 'Gói VIP',
                'duration_label' => '1 / 3 / 12 tháng',
                'warranty_label' => 'BH VIP',
                'features' => [
                    "Hạn mức cao nhất hoặc nâng cấp chính chủ {$serviceName}",
                    'Ưu tiên hỗ trợ kỹ thuật 1-1 trực tiếp',
                ],
                'price_1m' => null,
                'price_3m' => null,
                'price_12m' => null,
                'stock' => null,
            ],
        ];
    }
}
