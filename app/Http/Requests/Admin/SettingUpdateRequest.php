<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('access-admin');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:150'],
            'zalo_phone' => ['required', 'string', 'regex:/^[0-9+\s.-]{8,20}$/'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'warranty_text' => ['required', 'string', 'max:3000'],
            'footer_text' => ['required', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_name.required' => 'Tên website không được để trống.',
            'zalo_phone.required' => 'Số điện thoại Zalo không được để trống.',
            'zalo_phone.regex' => 'Số điện thoại Zalo không đúng định dạng.',
            'hero_title.required' => 'Tiêu đề chính trang chủ không được để trống.',
            'hero_subtitle.required' => 'Mô tả ngắn trang chủ không được để trống.',
            'warranty_text.required' => 'Nội dung cam kết bảo hành không được để trống.',
            'footer_text.required' => 'Nội dung chân trang không được để trống.',
        ];
    }
}
