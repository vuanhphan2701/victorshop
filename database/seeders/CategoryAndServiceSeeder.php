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
     * Seed 7 categories, 65 digital services with local SVG brand logos,
     * and exact packages/prices/stock for services shown in the user's screenshots.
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

                $logoRelativePath = "logos/{$serviceSlug}.svg";
                File::put(
                    storage_path('app/public/'.$logoRelativePath),
                    $this->generateBrandSvg($serviceSlug, $serviceName)
                );

                $service = Service::withTrashed()->updateOrCreate(
                    ['slug' => $serviceSlug],
                    [
                        'category_id' => $category->id,
                        'name' => $serviceName,
                        'logo_path' => $logoRelativePath,
                        'short_description' => "Gói dịch vụ và tài khoản {$serviceName} bản quyền, kích hoạt nhanh qua Zalo, bảo hành trọn thời hạn.",
                        'description' => "Cung cấp các gói {$serviceName} từ cơ bản đến cao cấp phù hợp cho nhu cầu cá nhân và đội nhóm.\n\n- Hỗ trợ kích hoạt hoặc bàn giao tài khoản nhanh trong ngày.\n- Bảo hành uy tín theo đúng quy định của từng gói dịch vụ.\n- Tư vấn chọn gói phù hợp trực tiếp qua Zalo 0901809114.",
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
     * Exact packages, prices, and stock quantities extracted from the user's screenshots.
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
                    'name' => 'Adobe All Apps 7 ngày BHF',
                    'duration_label' => '7 ngày',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Trọn bộ ứng dụng Adobe Creative Cloud dùng thử hoặc ngắn hạn 7 ngày.',
                    'features' => [
                        'Sử dụng đầy đủ bộ ứng dụng Adobe All Apps',
                        'Thời hạn sử dụng: 7 ngày',
                        'Bảo hành Full (BHF) suốt thời gian gói',
                    ],
                    'price_1m' => 95000,
                    'stock' => 74,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Adobe All Apps 14 ngày BHF',
                    'duration_label' => '14 ngày',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Trọn bộ ứng dụng Adobe Creative Cloud thời hạn 14 ngày.',
                    'features' => [
                        'Sử dụng đầy đủ bộ ứng dụng Adobe All Apps',
                        'Thời hạn sử dụng: 14 ngày',
                        'Bảo hành Full (BHF) suốt thời gian gói',
                    ],
                    'price_1m' => 150000,
                    'stock' => 42,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Adobe All Apps 30 ngày BHF',
                    'duration_label' => '30 ngày',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Adobe All Apps 30 ngày ổn định, bảo hành trọn gói.',
                    'features' => [
                        'Mở khóa toàn bộ ứng dụng Adobe (Photoshop, Illustrator, Premiere...)',
                        'Thời hạn sử dụng: 30 ngày',
                        'Bảo hành Full (BHF) 1 đổi 1',
                    ],
                    'price_1m' => 250000,
                    'stock' => 25,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot Adobe All Apps 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Slot nâng cấp Adobe All Apps 1 tháng bảo hành full.',
                    'features' => [
                        'Slot Adobe All Apps chính hãng',
                        'Thời hạn sử dụng: 1 tháng',
                        'Bảo hành Full (BHF) suốt thời gian sử dụng',
                    ],
                    'price_1m' => 270000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Adobe All Apps ByPass 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói Adobe All Apps ByPass tiết kiệm chi phí theo tháng.',
                    'features' => [
                        'Sử dụng các ứng dụng Adobe trên máy tính',
                        'Thời hạn sử dụng: 1 tháng',
                        'Bảo hành Full (BHF)',
                    ],
                    'price_1m' => 155000,
                    'stock' => 42,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => '[VIP] Adobe Cloud Pro All Apps 4 tháng BH 2 tháng',
                    'duration_label' => '4 tháng',
                    'warranty_label' => 'Bảo hành 2 tháng',
                    'description' => 'Gói VIP Adobe Cloud Pro All Apps thời hạn 4 tháng.',
                    'features' => [
                        'Tài khoản VIP Adobe Cloud Pro All Apps',
                        'Thời hạn gói: 4 tháng',
                        'Chính sách bảo hành: 2 tháng',
                    ],
                    'price_1m' => 700000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => '[VIP] Adobe Cloud Pro All Apps 4 tháng BHF',
                    'duration_label' => '4 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói VIP Adobe Cloud Pro All Apps 4 tháng bảo hành trọn thời gian.',
                    'features' => [
                        'Tài khoản VIP Adobe Cloud Pro All Apps cao cấp',
                        'Thời hạn sử dụng: 4 tháng',
                        'Bảo hành Full (BHF) trọn 4 tháng',
                    ],
                    'price_1m' => 900000,
                    'stock' => 4,
                ],
            ],

            // 2. Cursor (3 packages)
            'cursor' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'API Cursor Pro 2600 Credits 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói API Cursor Pro hạn mức 2600 Credits dùng trong 1 tháng.',
                    'features' => [
                        'Hạn mức: 2.600 Credits / 1 tháng',
                        'Tích hợp trình lập trình AI Cursor Pro',
                        'Bảo hành Full (BHF) suốt 1 tháng',
                    ],
                    'price_1m' => 199000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'API Cursor Pro 400 Credits/ngày 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói API Cursor Pro cấp 400 Credits mỗi ngày suốt 1 tháng.',
                    'features' => [
                        'Hạn mức: 400 Credits / ngày (làm mới hàng ngày)',
                        'Thời hạn sử dụng: 1 tháng',
                        'Bảo hành Full (BHF) 1 đổi 1',
                    ],
                    'price_1m' => 299000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'API Cursor Pro 6500 Credits 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói API Cursor Pro hạn mức lớn 6500 Credits trong 1 tháng.',
                    'features' => [
                        'Hạn mức tổng: 6.500 Credits / 1 tháng',
                        'Phù hợp lập trình viên cường độ cao',
                        'Bảo hành Full (BHF) trọn thời hạn',
                    ],
                    'price_1m' => 299000,
                    'stock' => 1,
                ],
            ],

            // 3. AutoDesk (3 packages)
            'autodesk' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Autodesk Full Apps Bản quyền 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói Autodesk Full Apps bản quyền thời hạn 1 năm bảo hành full.',
                    'features' => [
                        'Mở khóa trọn bộ Autodesk (AutoCAD, Revit, 3ds Max, Maya...)',
                        'Thời hạn sử dụng: 1 năm',
                        'Bảo hành Full (BHF) suốt 1 năm',
                    ],
                    'price_1m' => 59000,
                    'price_12m' => 59000,
                    'stock' => 173,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Nâng Cấp Autodesk 1 App 3 năm BH 1 năm',
                    'duration_label' => '3 năm',
                    'warranty_label' => 'Bảo hành 1 năm',
                    'description' => 'Nâng cấp chính chủ 1 ứng dụng Autodesk tự chọn thời hạn 3 năm.',
                    'features' => [
                        'Nâng cấp 1 App Autodesk tùy chọn trên tài khoản của bạn',
                        'Thời hạn gói: 3 năm',
                        'Bảo hành uy tín 1 năm',
                    ],
                    'price_1m' => 99000,
                    'price_12m' => 99000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Nâng Cấp Autodesk Full Apps 3 năm BH 1 năm',
                    'duration_label' => '3 năm',
                    'warranty_label' => 'Bảo hành 1 năm',
                    'description' => 'Nâng cấp trọn bộ Autodesk Full Apps thời hạn 3 năm.',
                    'features' => [
                        'Nâng cấp toàn bộ ứng dụng Autodesk Full Apps',
                        'Thời hạn gói: 3 năm',
                        'Bảo hành 1 năm trực tiếp qua Zalo',
                    ],
                    'price_1m' => 139000,
                    'price_12m' => 139000,
                    'stock' => null, // ∞
                ],
            ],

            // 4. Canva (7 packages)
            'canva' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Canva Pro chính chủ 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Nâng cấp Canva Pro trực tiếp trên email chính chủ của bạn 1 tháng.',
                    'features' => [
                        'Nâng cấp trực tiếp trên tài khoản Canva chính chủ',
                        'Thời hạn: 1 tháng',
                        'Bảo hành Full (BHF)',
                    ],
                    'price_1m' => 12000,
                    'stock' => 79,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Slot Canva Pro 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tham gia đội Canva Pro 1 tháng mở khóa đầy đủ tính năng.',
                    'features' => [
                        'Mở khóa toàn bộ kho mẫu, font chữ và công cụ xóa nền Pro',
                        'Thời hạn: 1 tháng',
                        'Bảo hành Full (BHF)',
                    ],
                    'price_1m' => 12000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Slot Canva Education 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói Canva Education 1 năm tiết kiệm chi phí, bảo hành trọn năm.',
                    'features' => [
                        'Tài khoản thuộc nhóm Canva Education',
                        'Thời hạn sử dụng: 1 năm',
                        'Bảo hành Full (BHF) 12 tháng',
                    ],
                    'price_1m' => 15000,
                    'price_12m' => 15000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot Canva Pro 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói Slot Canva Pro dài hạn 1 năm, ổn định, bảo hành full.',
                    'features' => [
                        'Sử dụng đầy đủ tính năng Canva Pro & AI Magic Studio',
                        'Thời hạn sử dụng: 1 năm',
                        'Bảo hành Full (BHF) suốt 12 tháng',
                    ],
                    'price_1m' => 99000,
                    'price_12m' => 99000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Admin 100 Slot Canva Business 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Admin quản lý 100 thành viên Canva Business 1 tháng.',
                    'features' => [
                        'Quyền Admin mời tối đa 100 Slot thành viên',
                        'Thời hạn: 1 tháng',
                        'Bảo hành Full (BHF)',
                    ],
                    'price_1m' => 35000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Admin 50 Slot Canva Pro Vĩnh viễn BH 7 ngày',
                    'duration_label' => 'Vĩnh viễn',
                    'warranty_label' => 'Bảo hành 7 ngày',
                    'description' => 'Tài khoản Admin quản lý 50 Slot Canva Pro.',
                    'features' => [
                        'Quyền Admin chủ đội mời 50 Slot Canva Pro',
                        'Loại gói: Vĩnh viễn',
                        'Bảo hành: 7 ngày',
                    ],
                    'price_1m' => 890000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Admin 50 Slot Canva Pro NonProfit 1 năm BHF',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Admin chủ đội 50 Slot Canva Pro NonProfit 1 năm BHF.',
                    'features' => [
                        'Quyền Admin mời và quản lý 50 Slot Canva Pro NonProfit',
                        'Thời hạn sử dụng: 1 năm',
                        'Bảo hành Full (BHF) trọn 1 năm',
                    ],
                    'price_1m' => 2300000,
                    'price_12m' => 2300000,
                    'stock' => 2,
                ],
            ],

            // 5. Capcut (4 packages)
            'capcut' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Capcut Pro 1 tháng BHF',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Capcut Pro 1 tháng sử dụng trên điện thoại & máy tính.',
                    'features' => [
                        'Mở khóa toàn bộ hiệu ứng, chuyển cảnh, phụ đề tự động Pro',
                        'Thời hạn sử dụng: 1 tháng',
                        'Bảo hành Full (BHF)',
                    ],
                    'price_1m' => 50000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Capcut Pro 3 tháng BHF',
                    'duration_label' => '3 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Capcut Pro thời hạn 3 tháng bảo hành trọn gói.',
                    'features' => [
                        'Đầy đủ tính năng Capcut Pro trên PC, Web và Mobile',
                        'Thời hạn sử dụng: 3 tháng',
                        'Bảo hành Full (BHF) suốt 3 tháng',
                    ],
                    'price_1m' => 180000,
                    'price_3m' => 180000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Capcut Pro 6 tháng BHF',
                    'duration_label' => '6 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Tài khoản Capcut Pro thời hạn 6 tháng tiết kiệm hơn.',
                    'features' => [
                        'Đầy đủ tính năng Capcut Pro & lưu trữ đám mây',
                        'Thời hạn sử dụng: 6 tháng',
                        'Bảo hành Full (BHF) suốt 6 tháng',
                    ],
                    'price_1m' => 250000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Capcut Pro 12 tháng BHF',
                    'duration_label' => '12 tháng',
                    'warranty_label' => 'Bảo hành Full (BHF)',
                    'description' => 'Gói Capcut Pro 12 tháng tối ưu chi phí cho nhà sáng tạo nội dung.',
                    'features' => [
                        'Sử dụng trọn bộ công cụ chỉnh sửa video Capcut Pro',
                        'Thời hạn sử dụng: 12 tháng',
                        'Bảo hành Full (BHF) trọn 1 năm',
                    ],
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
                    'description' => 'Mã OTP xác thực tài khoản Codex / ChatGPT nhanh chóng.',
                    'features' => [
                        'Hỗ trợ nhận mã OTP verify Codex / ChatGPT',
                        'Xử lý nhanh qua Zalo',
                    ],
                    'price_1m' => 9000,
                    'stock' => 611,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'ChatGPT Offer Trial Plus 1 tháng (G Pay)',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Hỗ trợ kích hoạt',
                    'description' => 'Gói Offer Trial ChatGPT Plus 1 tháng thanh toán qua Google Pay.',
                    'features' => [
                        'Trải nghiệm tính năng ChatGPT Plus 1 tháng',
                        'Kích hoạt qua Offer Trial (G Pay)',
                    ],
                    'price_1m' => 12000,
                    'stock' => 1592,
                ],
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Code Chatgpt Go 3 tháng BH 24H',
                    'duration_label' => '3 tháng',
                    'warranty_label' => 'Bảo hành 24H',
                    'description' => 'Code kích hoạt gói ChatGPT Go thời hạn 3 tháng.',
                    'features' => [
                        'Code kích hoạt thời hạn 3 tháng',
                        'Bảo hành 24 giờ sau khi nhận code',
                    ],
                    'price_1m' => 99000,
                    'price_3m' => 99000,
                    'stock' => 18,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'ChatGPT Plus 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Tài khoản ChatGPT Plus 1 tháng mở khóa các mô hình GPT mới nhất.',
                    'features' => [
                        'Tài khoản đã nâng cấp sẵn ChatGPT Plus 1 tháng',
                        'Sử dụng tạo ảnh, phân tích file, reasoning nâng cao',
                        'Bảo hành 3 ngày đầu sử dụng',
                    ],
                    'price_1m' => 120000,
                    'stock' => 15,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Slot ChatGPT Business 1 tháng BH 1 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 1 ngày',
                    'description' => 'Slot tham gia workspace ChatGPT Business (Team) 1 tháng.',
                    'features' => [
                        'Hạn mức tin nhắn cao hơn gói Plus thông thường',
                        'Workspace riêng tư trong gói Business',
                        'Bảo hành 1 ngày',
                    ],
                    'price_1m' => 300000,
                    'stock' => null, // ∞
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'ChatGPT Business 125$ Plan 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Gói ChatGPT Business 125$ Plan 1 tháng dành cho nhóm.',
                    'features' => [
                        'Gói ChatGPT Business 125$ Plan chính hãng',
                        'Thời hạn: 1 tháng',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 900000,
                    'stock' => 5,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'ChatGPT Pro 200$ - 1 tháng BH Login',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành Login',
                    'description' => 'Tài khoản ChatGPT Pro (gói 200$/tháng của OpenAI) hạn mức tối đa.',
                    'features' => [
                        'Gói ChatGPT Pro 200$ cao cấp nhất của OpenAI',
                        'Truy cập không giới hạn các mô hình o1/o3 Pro & Sora',
                        'Bảo hành đăng nhập (BH Login)',
                    ],
                    'price_1m' => 2100000,
                    'stock' => 2,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'ChatGPT Pro 500$ - 1 tháng KBH',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Không bảo hành (KBH)',
                    'description' => 'Gói ChatGPT Pro hạn mức 500$ trong 1 tháng.',
                    'features' => [
                        'Tài khoản ChatGPT Pro 500$ hạn mức cực lớn',
                        'Thời hạn: 1 tháng (KBH)',
                    ],
                    'price_1m' => 3100000,
                    'stock' => 1,
                ],
            ],

            // 7. Dreamina (6 packages)
            'dreamina' => [
                [
                    'tier' => ServicePlan::TIER_BASIC,
                    'name' => 'Dreamina Basic 4,7K Credits 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Tài khoản Dreamina AI tạo ảnh & video có sẵn 4.700 Credits.',
                    'features' => [
                        'Có sẵn 4.700 Credits sử dụng trong 1 tháng',
                        'Tạo ảnh & video AI chất lượng cao trên Dreamina',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 125000,
                    'stock' => 4,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina Advanced 8,6K Credits 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Tài khoản Dreamina Advanced 8.600 Credits trong 1 tháng.',
                    'features' => [
                        'Có sẵn 8.600 Credits gói Advanced',
                        'Thời hạn: 1 tháng',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 750000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina US 8K6 Credits 7 ngày',
                    'duration_label' => '7 ngày',
                    'warranty_label' => 'Hỗ trợ kích hoạt',
                    'description' => 'Tài khoản Dreamina US có sẵn 8.600 Credits dùng trong 7 ngày.',
                    'features' => [
                        'Tài khoản vùng US có sẵn 8.600 Credits',
                        'Thời hạn sử dụng: 7 ngày',
                    ],
                    'price_1m' => 770000,
                    'stock' => 4,
                ],
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Dreamina Advanced 53,4K Credits 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Gói Dreamina Advanced 53.400 Credits cho studio và creator.',
                    'features' => [
                        'Hạn mức lớn: 53.400 Credits trong 1 tháng',
                        'Tốc độ render ưu tiên của gói Advanced',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 1750000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Dreamina 59K Credits 1 tháng BH 3 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Tài khoản Dreamina 59.000 Credits sử dụng trong 1 tháng.',
                    'features' => [
                        'Có sẵn 59.000 Credits',
                        'Thời hạn: 1 tháng',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 3500000,
                    'stock' => 1,
                ],
                [
                    'tier' => ServicePlan::TIER_VIP,
                    'name' => 'Dreamina 64K Credits 1 tháng BH 15 ngày',
                    'duration_label' => '1 tháng',
                    'warranty_label' => 'Bảo hành 15 ngày',
                    'description' => 'Gói VIP Dreamina 64.000 Credits kèm bảo hành dài 15 ngày.',
                    'features' => [
                        'Có sẵn 64.000 Credits',
                        'Thời hạn: 1 tháng',
                        'Bảo hành mở rộng 15 ngày',
                    ],
                    'price_1m' => 3800000,
                    'stock' => 3,
                ],
            ],

            // 8. Duolingo (1 package)
            'duolingo' => [
                [
                    'tier' => ServicePlan::TIER_PRO,
                    'name' => 'Redeem Duolingo Super 1 năm BH 3 ngày',
                    'duration_label' => '1 năm',
                    'warranty_label' => 'Bảo hành 3 ngày',
                    'description' => 'Nâng cấp Redeem Duolingo Super 1 năm không giới hạn trái tim, không quảng cáo.',
                    'features' => [
                        'Nâng cấp Duolingo Super thời hạn 1 năm',
                        'Không quảng cáo, trái tim vô hạn, luyện tập lỗi sai cá nhân hóa',
                        'Bảo hành 3 ngày',
                    ],
                    'price_1m' => 30000,
                    'price_12m' => 30000,
                    'stock' => 1,
                ],
            ],
        ];
    }

    /**
     * Default 3 plans for other services whose prices are not entered yet.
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
                'warranty_label' => 'Bảo hành Full',
                'description' => "Gói tiết kiệm chi phí cho nhu cầu sử dụng {$serviceName} cơ bản.",
                'features' => [
                    "Đầy đủ tính năng cơ bản của {$serviceName}",
                    'Bàn giao nhanh qua Zalo trong ngày',
                    'Bảo hành trọn thời gian đăng ký',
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
                'warranty_label' => 'Bảo hành 1 đổi 1',
                'description' => "Gói tiêu chuẩn ổn định, phù hợp làm việc hàng ngày với {$serviceName}.",
                'features' => [
                    "Sử dụng đầy đủ tính năng Pro của {$serviceName}",
                    'Tài khoản riêng tư, hoạt động ổn định',
                    'Hỗ trợ kỹ thuật ưu tiên qua Zalo',
                    'Bảo hành 1 đổi 1 suốt thời hạn',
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
                'warranty_label' => 'Bảo hành VIP',
                'description' => "Gói cao cấp nhất của {$serviceName}, hạn mức tối đa hoặc nâng cấp chính chủ.",
                'features' => [
                    "Toàn bộ quyền lợi cao cấp nhất của {$serviceName}",
                    'Hỗ trợ nâng cấp chính chủ hoặc tài khoản riêng biệt',
                    'Hạn mức sử dụng cao nhất, không lo gián đoạn',
                    'Bảo hành VIP hỗ trợ 1-1 trực tiếp',
                ],
                'price_1m' => null,
                'price_3m' => null,
                'price_12m' => null,
                'stock' => null,
            ],
        ];
    }

    /**
     * Generate a clean, local SVG brand icon for each of the 65 applications (no external hotlinking).
     */
    protected function generateBrandSvg(string $slug, string $name): string
    {
        $brands = [
            'adobe' => ['bg' => '#FA0F00', 'fg' => '#FFFFFF', 'label' => 'Ae', 'shape' => 'adobe'],
            'antigravity' => ['bg' => '#111827', 'fg' => '#3B82F6', 'label' => 'A', 'shape' => 'triangle'],
            'api-claude' => ['bg' => '#D97757', 'fg' => '#FFFFFF', 'label' => 'AI'],
            'claude-official' => ['bg' => '#D97757', 'fg' => '#FFFFFF', 'label' => 'Cl'],
            'api-codex' => ['bg' => '#10A37F', 'fg' => '#FFFFFF', 'label' => 'Cx'],
            'chatgpt' => ['bg' => '#10A37F', 'fg' => '#FFFFFF', 'label' => 'GPT'],
            'cursor' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Cu'],
            'api-deepseek' => ['bg' => '#2563EB', 'fg' => '#FFFFFF', 'label' => 'DS'],
            'api-gemini' => ['bg' => '#1D4ED8', 'fg' => '#FFFFFF', 'label' => 'Ge', 'shape' => 'star'],
            'autodesk' => ['bg' => '#0696D7', 'fg' => '#FFFFFF', 'label' => 'AD'],
            'canva' => ['bg' => '#00C4CC', 'fg' => '#FFFFFF', 'label' => 'Ca'],
            'capcut' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'CC'],
            'dreamina' => ['bg' => '#0EA5E9', 'fg' => '#FFFFFF', 'label' => 'Dr', 'shape' => 'star'],
            'duolingo' => ['bg' => '#58CC02', 'fg' => '#FFFFFF', 'label' => 'Duo'],
            'elevenlabs' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'II'],
            'facebook' => ['bg' => '#1877F2', 'fg' => '#FFFFFF', 'label' => 'f'],
            'figma' => ['bg' => '#F24E1E', 'fg' => '#FFFFFF', 'label' => 'Fi'],
            'gamma' => ['bg' => '#1E40AF', 'fg' => '#FFFFFF', 'label' => 'G'],
            'gmail' => ['bg' => '#EA4335', 'fg' => '#FFFFFF', 'label' => 'M'],
            'gpm' => ['bg' => '#2563EB', 'fg' => '#FFFFFF', 'label' => 'GPM'],
            'grok' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Gk'],
            'heygen' => ['bg' => '#4F46E5', 'fg' => '#FFFFFF', 'label' => 'HG'],
            'higgsfield' => ['bg' => '#65A30D', 'fg' => '#111827', 'label' => 'Hf'],
            'kling' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Kl'],
            'krea' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Kr'],
            'locket' => ['bg' => '#F59E0B', 'fg' => '#111827', 'label' => 'Lk'],
            'lovable' => ['bg' => '#E11D48', 'fg' => '#FFFFFF', 'label' => 'Lv'],
            'manus' => ['bg' => '#374151', 'fg' => '#FFFFFF', 'label' => 'Mn'],
            'mb-bank' => ['bg' => '#1D4ED8', 'fg' => '#FFFFFF', 'label' => 'MB'],
            'meitu' => ['bg' => '#E11D48', 'fg' => '#FFFFFF', 'label' => 'MT'],
            'microsoft-365' => ['bg' => '#2563EB', 'fg' => '#FFFFFF', 'label' => '365'],
            'minimax' => ['bg' => '#DC2626', 'fg' => '#FFFFFF', 'label' => 'MM'],
            'notion' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'N'],
            'zoom' => ['bg' => '#2D8CFF', 'fg' => '#FFFFFF', 'label' => 'Zm'],
            'openart' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'OA'],
            'outlook' => ['bg' => '#0078D4', 'fg' => '#FFFFFF', 'label' => 'Ol'],
            'perplexity' => ['bg' => '#0F766E', 'fg' => '#FFFFFF', 'label' => 'Px'],
            'quizlet' => ['bg' => '#4255FF', 'fg' => '#FFFFFF', 'label' => 'Q'],
            'qwen' => ['bg' => '#4F46E5', 'fg' => '#FFFFFF', 'label' => 'Qw'],
            'runway' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'R'],
            'spotify' => ['bg' => '#1DB954', 'fg' => '#FFFFFF', 'label' => 'Sp'],
            'vpn-proxy' => ['bg' => '#0284C7', 'fg' => '#FFFFFF', 'label' => 'VPN'],
            'wink' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Wk'],
            'xingtu' => ['bg' => '#65A30D', 'fg' => '#FFFFFF', 'label' => 'XT'],
            'youtube' => ['bg' => '#FF0000', 'fg' => '#FFFFFF', 'label' => 'YT', 'shape' => 'play'],
            'muse-ai' => ['bg' => '#0284C7', 'fg' => '#FFFFFF', 'label' => 'M'],
            'kiro' => ['bg' => '#7C3AED', 'fg' => '#FFFFFF', 'label' => 'Ki'],
            'jetbrains' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'JB'],
            'linkedin' => ['bg' => '#0A66C2', 'fg' => '#FFFFFF', 'label' => 'in'],
            'google-one' => ['bg' => '#2563EB', 'fg' => '#FFFFFF', 'label' => 'G1'],
            'netflix' => ['bg' => '#111827', 'fg' => '#E50914', 'label' => 'N'],
            'replit' => ['bg' => '#F26207', 'fg' => '#FFFFFF', 'label' => 'Rp'],
            'alight-motion' => ['bg' => '#111827', 'fg' => '#38BDF8', 'label' => 'AM'],
            'wispr-flow' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'WF'],
            'tool-veo3' => ['bg' => '#1E3A8A', 'fg' => '#FFFFFF', 'label' => 'V3'],
            'google-flow-veo3-ultra' => ['bg' => '#1D4ED8', 'fg' => '#FFFFFF', 'label' => 'Veo'],
            'amazon-prime' => ['bg' => '#00A8E1', 'fg' => '#FFFFFF', 'label' => 'Pr'],
            'genspark' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'GS'],
            'framer' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Fr'],
            'leonardo-ai' => ['bg' => '#B45309', 'fg' => '#FFFFFF', 'label' => 'LA'],
            'pippit-ai' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Pp'],
            'picsart' => ['bg' => '#C026D3', 'fg' => '#FFFFFF', 'label' => 'Pa'],
            'scribd' => ['bg' => '#0F766E', 'fg' => '#FFFFFF', 'label' => 'Sc'],
            'seedance' => ['bg' => '#111827', 'fg' => '#FFFFFF', 'label' => 'Sd'],
            'freepik' => ['bg' => '#2563EB', 'fg' => '#FFFFFF', 'label' => 'Fp'],
        ];

        $meta = $brands[$slug] ?? [
            'bg' => '#0068FF',
            'fg' => '#FFFFFF',
            'label' => mb_strtoupper(mb_substr($name, 0, 2, 'UTF-8'), 'UTF-8'),
        ];

        $bg = $meta['bg'];
        $fg = $meta['fg'];
        $label = htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8');
        $shape = $meta['shape'] ?? 'text';

        if ($shape === 'adobe') {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
    <rect width="120" height="120" rx="26" fill="{$bg}"/>
    <path d="M71 26H94V94L71 26ZM49 26H26V94L49 26ZM60 51L75 94H61L55 77H44L60 51Z" fill="{$fg}"/>
</svg>
SVG;
        }

        if ($shape === 'play') {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
    <rect width="120" height="120" rx="26" fill="{$bg}"/>
    <path d="M48 38L84 60L48 82V38Z" fill="{$fg}"/>
</svg>
SVG;
        }

        if ($shape === 'triangle') {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
    <rect width="120" height="120" rx="26" fill="{$bg}"/>
    <path d="M60 26L92 90H75L60 56L45 90H28L60 26Z" fill="{$fg}"/>
</svg>
SVG;
        }

        if ($shape === 'star') {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
    <rect width="120" height="120" rx="26" fill="{$bg}"/>
    <path d="M60 22C62 44 76 58 98 60C76 62 62 76 60 98C58 76 44 62 22 60C44 58 58 44 60 22Z" fill="{$fg}"/>
</svg>
SVG;
        }

        $fontSize = mb_strlen($label) >= 3 ? 34 : (mb_strlen($label) === 2 ? 42 : 52);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">
    <rect width="120" height="120" rx="26" fill="{$bg}"/>
    <text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="{$fg}" font-family="Arial, Helvetica, sans-serif" font-weight="800" font-size="{$fontSize}">{$label}</text>
</svg>
SVG;
    }
}
