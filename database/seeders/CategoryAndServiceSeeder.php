<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\ServicePlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryAndServiceSeeder extends Seeder
{
    /**
     * Seed categories, 73 digital services, and 3 plans (basic, pro, vip) per service with null prices.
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
            'Youtube',
            'NetFlix',
            'Microsoft 365',
            'Google Flow Veo3 Ultra',
            'ElevenLabs',
        ];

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

                $service = Service::withTrashed()->updateOrCreate(
                    ['slug' => $serviceSlug],
                    [
                        'category_id' => $category->id,
                        'name' => $serviceName,
                        'short_description' => "Gói dịch vụ và tài khoản {$serviceName} bản quyền, kích hoạt nhanh qua Zalo, bảo hành trọn thời hạn.",
                        'description' => "Cung cấp các gói {$serviceName} từ cơ bản đến cao cấp (Basic, Pro, VIP) phù hợp cho nhu cầu cá nhân và đội nhóm.\n\n- Hỗ trợ kích hoạt hoặc bàn giao tài khoản nhanh trong ngày.\n- Bảo hành 1 đổi 1 suốt thời gian đăng ký sử dụng.\n- Tư vấn chọn gói phù hợp trực tiếp qua Zalo.",
                        'badge' => $isFeatured ? 'Phổ biến' : null,
                        'sort_order' => $srvIndex + 1,
                        'is_active' => true,
                        'is_featured' => $isFeatured,
                        'deleted_at' => null,
                    ]
                );

                $plans = [
                    [
                        'tier' => ServicePlan::TIER_BASIC,
                        'name' => 'Gói Basic',
                        'description' => "Gói tiết kiệm chi phí cho nhu cầu sử dụng {$serviceName} cơ bản.",
                        'features' => [
                            "Đầy đủ tính năng cơ bản của {$serviceName}",
                            'Bàn giao nhanh qua Zalo trong ngày',
                            'Bảo hành trọn thời gian đăng ký',
                        ],
                        'sort_order' => 1,
                    ],
                    [
                        'tier' => ServicePlan::TIER_PRO,
                        'name' => 'Gói Pro',
                        'description' => "Gói tiêu chuẩn ổn định, phù hợp làm việc hàng ngày với {$serviceName}.",
                        'features' => [
                            "Sử dụng đầy đủ tính năng Pro của {$serviceName}",
                            'Tài khoản riêng tư, hoạt động ổn định',
                            'Hỗ trợ kỹ thuật ưu tiên qua Zalo',
                            'Bảo hành 1 đổi 1 suốt thời hạn',
                        ],
                        'sort_order' => 2,
                    ],
                    [
                        'tier' => ServicePlan::TIER_VIP,
                        'name' => 'Gói VIP',
                        'description' => "Gói cao cấp nhất của {$serviceName}, hạn mức tối đa hoặc nâng cấp chính chủ.",
                        'features' => [
                            "Toàn bộ quyền lợi cao cấp nhất của {$serviceName}",
                            'Hỗ trợ nâng cấp chính chủ hoặc tài khoản riêng biệt',
                            'Hạn mức sử dụng cao nhất, không lo gián đoạn',
                            'Bảo hành VIP hỗ trợ 1-1 trực tiếp',
                        ],
                        'sort_order' => 3,
                    ],
                ];

                foreach ($plans as $planData) {
                    ServicePlan::query()->updateOrCreate(
                        [
                            'service_id' => $service->id,
                            'tier' => $planData['tier'],
                        ],
                        [
                            'name' => $planData['name'],
                            'description' => $planData['description'],
                            'features' => $planData['features'],
                            'price_1m' => null,
                            'price_3m' => null,
                            'price_12m' => null,
                            'is_active' => true,
                            'sort_order' => $planData['sort_order'],
                        ]
                    );
                }
            }
        }
    }
}
