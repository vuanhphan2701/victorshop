<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed default site settings.
     */
    public function run(): void
    {
        $zaloPhone = (string) env('ZALO_PHONE', '0901809114');

        $defaults = [
            'site_name' => 'VictorShop',
            'zalo_phone' => $zaloPhone !== '' ? $zaloPhone : '0901809114',
            'hero_title' => 'Tài khoản & phần mềm bản quyền giá tốt, bảo hành trọn thời hạn',
            'hero_subtitle' => 'Cung cấp tài khoản AI, thiết kế, lập trình, văn phòng và giải trí. Nhắn Zalo nhận tài khoản ngay trong ngày, hỗ trợ 1 đổi 1 suốt thời gian sử dụng.',
            'warranty_text' => 'Bảo hành 1 đổi 1 hoặc hoàn tiền theo thời gian còn lại nếu phát sinh lỗi từ hệ thống. Hỗ trợ kỹ thuật trực tiếp qua Zalo suốt quá trình sử dụng.',
            'footer_text' => 'VictorShop là đơn vị bán dịch vụ độc lập, tên và nhãn hiệu thuộc về chủ sở hữu tương ứng.',
            'contact_hours' => '08:00 - 23:00 (Tất cả các ngày trong tuần)',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Setting::clearCache();
    }
}
