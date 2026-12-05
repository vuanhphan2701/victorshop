<?php

namespace App\Http\Requests\Admin;

use App\Models\ServicePlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ServicePlanBulkUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('access-admin');
    }

    protected function prepareForValidation(): void
    {
        $plans = $this->input('plans', []);
        if (! is_array($plans)) {
            return;
        }

        foreach ($plans as $key => $plan) {
            if (! is_array($plan)) {
                continue;
            }

            foreach (['price_1m', 'price_3m', 'price_12m'] as $priceKey) {
                $raw = $plan[$priceKey] ?? null;
                if ($raw === '' || $raw === null) {
                    $plans[$key][$priceKey] = null;
                } else {
                    $cleaned = preg_replace('/[^0-9]/', '', (string) $raw);
                    $plans[$key][$priceKey] = $cleaned === '' ? null : (int) $cleaned;
                }
            }

            $rawStock = $plan['stock'] ?? null;
            if ($rawStock === '' || $rawStock === null) {
                $plans[$key]['stock'] = null;
            } else {
                $cleanedStock = preg_replace('/[^0-9]/', '', (string) $rawStock);
                $plans[$key]['stock'] = $cleanedStock === '' ? null : (int) $cleanedStock;
            }

            $plans[$key]['is_active'] = ! empty($plan['is_active']);
            $plans[$key]['remove_image'] = ! empty($plan['remove_image']);
            $plans[$key]['delete'] = ! empty($plan['delete']);

            // Preserve uploaded file instance inside the merged array so validation and $request->file() always see it
            if ($this->hasFile("plans.{$key}.image")) {
                $plans[$key]['image'] = $this->file("plans.{$key}.image");
            }
        }

        $this->merge(['plans' => $plans]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $serviceId = $this->route('service')?->id ?? $this->route('service');

        return [
            'plans' => ['required', 'array'],
            'plans.*.id' => [
                'nullable',
                'integer',
                Rule::exists('service_plans', 'id')->where('service_id', $serviceId),
            ],
            'plans.*.tier' => ['nullable', 'string', Rule::in(array_keys(ServicePlan::TIERS))],
            'plans.*.name' => ['required', 'string', 'max:255'],
            'plans.*.image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'plans.*.remove_image' => ['nullable', 'boolean'],
            'plans.*.duration_label' => ['nullable', 'string', 'max:100'],
            'plans.*.warranty_label' => ['nullable', 'string', 'max:100'],
            'plans.*.description' => ['nullable', 'string', 'max:500'],
            'plans.*.features_text' => ['nullable', 'string', 'max:3000'],
            'plans.*.price_1m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.price_3m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.price_12m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'plans.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'plans.*.is_active' => ['required', 'boolean'],
            'plans.*.delete' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plans.*.id.exists' => 'Gói dịch vụ không hợp lệ hoặc không thuộc dịch vụ đang chỉnh sửa.',
            'plans.*.name.required' => 'Tên gói dịch vụ không được để trống.',
            'plans.*.image.image' => 'Ảnh gói phải là file hình ảnh hợp lệ (JPG, PNG, WEBP).',
            'plans.*.image.mimes' => 'Ảnh gói chỉ chấp nhận định dạng an toàn JPG, PNG hoặc WEBP.',
            'plans.*.image.max' => 'Dung lượng ảnh gói tối đa là 2MB.',
            'plans.*.price_1m.integer' => 'Giá phải là số nguyên VNĐ.',
            'plans.*.price_3m.integer' => 'Giá 3 tháng phải là số nguyên VNĐ.',
            'plans.*.price_12m.integer' => 'Giá 12 tháng phải là số nguyên VNĐ.',
            'plans.*.stock.integer' => 'Số lượng tồn kho phải là số nguyên không âm.',
        ];
    }
}
