<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GoZaloRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'service_plan_id' => ['nullable', 'integer', 'exists:service_plans,id'],
            'duration' => ['nullable', 'integer', Rule::in([1, 3, 12])],
            'referrer' => ['nullable', 'string', 'max:500'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom Vietnamese validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_id.exists' => 'Dịch vụ đã chọn không hợp lệ.',
            'service_plan_id.exists' => 'Gói dịch vụ đã chọn không hợp lệ.',
            'duration.in' => 'Thời hạn gói phải là 1, 3 hoặc 12 tháng.',
        ];
    }
}
