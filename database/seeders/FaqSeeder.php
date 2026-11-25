<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Seed default frequently asked questions.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Sau khi nhắn Zalo bao lâu thì tôi nhận được tài khoản?',
                'answer' => 'Thông thường bạn sẽ nhận được tài khoản hoặc nâng cấp chính chủ trong vòng 5 - 30 phút sau khi xác nhận thanh toán qua Zalo.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Tài khoản là dùng riêng hay dùng chung, có nâng cấp chính chủ được không?',
                'answer' => 'VictorShop có đầy đủ các gói: Basic (tiết kiệm/dùng chung ổn định), Pro (tài khoản cấp riêng) và VIP (nâng cấp trực tiếp trên email chính chủ của bạn). Chi tiết được ghi rõ ở từng gói dịch vụ.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Chính sách bảo hành tại VictorShop như thế nào?',
                'answer' => 'Tất cả gói dịch vụ đều được bảo hành đúng số tháng bạn đăng ký (1, 3 hoặc 12 tháng). Nếu tài khoản gặp sự cố không khắc phục được, VictorShop đổi mới 1-1 hoặc hoàn tiền theo số ngày còn lại.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Tôi thanh toán bằng hình thức nào?',
                'answer' => 'Bạn không cần tạo tài khoản hay thanh toán tự động trên web. Sau khi chọn gói và bấm "Mua qua Zalo", bạn chuyển khoản ngân hàng trực tiếp theo hướng dẫn của nhân viên tư vấn trên Zalo.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Vì sao một số gói dịch vụ hiển thị giá "Liên hệ"?',
                'answer' => 'Một số dịch vụ hoặc gói API có mức giá thay đổi theo hạn mức credit hoặc chương trình khuyến mãi từng thời điểm. Bạn chỉ cần bấm "Mua qua Zalo" để nhận báo giá chính xác nhất.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Tôi có thể gia hạn trên tài khoản đang dùng khi hết hạn không?',
                'answer' => 'Có. Trước khi hết hạn, bạn chỉ cần nhắn lại qua Zalo 0901809114 kèm mã đơn hàng hoặc email để được gia hạn tiếp mà không mất dữ liệu.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        if (Faq::query()->exists()) {
            return;
        }

        foreach ($faqs as $faq) {
            Faq::query()->firstOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
