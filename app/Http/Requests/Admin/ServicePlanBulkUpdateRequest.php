<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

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

        foreach ($plans as $tier => $plan) {
            if (! is_array($plan)) {
                continue;
            }

            foreach (['price_1m', 'price_3m', 'price_12m'] as $priceKey) {
                $raw = $plan[$priceKey] ?? null;
                if ($raw === '' || $raw === null) {
                    $plans[$tier][$priceKey] = null;
                } else {
                    $cleaned = preg_replace('/[^0-9]/', '', (string) $raw);
                    $plans[$tier][$priceKey] = $cleaned === '' ? null : (int) $cleaned;
                }
            }

            $plans[$tier]['is_active'] = ! empty($plan['is_active']);
        }

        $this->merge(['plans' => $plans]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'plans' => ['required', 'array'],
            'plans.*.name' => ['required', 'string', 'max:255'],
            'plans.*.description' => ['nullable', 'string', 'max:500'],
            'plans.*.features_text' => ['nullable', 'string', 'max:3000'],
            'plans.*.price_1m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.price_3m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.price_12m' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'plans.*.is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plans.*.name.required' => 'Tên gói dịch vụ không được để trống.',
            'plans.*.price_1m.integer' => 'Giá 1 tháng phải là số nguyên VNĐ.',
            'plans.*.price_3m.integer' => 'Giá 3 tháng phải là số nguyên VNĐ.',
            'plans.*.price_12m.integer' => 'Giá 12 tháng phải là số nguyên VNĐ.',
        ];
    }
}
