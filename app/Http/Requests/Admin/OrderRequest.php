<?php

namespace App\Http\Requests\Admin;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('access-admin');
    }

    protected function prepareForValidation(): void
    {
        $rawPrice = $this->input('price', 0);
        $cleanedPrice = preg_replace('/[^0-9]/', '', (string) $rawPrice);

        $this->merge([
            'price' => $cleanedPrice === '' ? 0 : (int) $cleanedPrice,
            'code' => trim((string) $this->input('code', '')) ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $orderId = $this->route('order')?->id ?? $this->route('order');
        $serviceId = $this->integer('service_id');

        return [
            'code' => [
                'nullable',
                'string',
                'max:32',
                Rule::unique('orders', 'code')->ignore($orderId),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_zalo' => ['required', 'string', 'max:50'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'service_plan_id' => [
                'nullable',
                'integer',
                Rule::exists('service_plans', 'id')->where(fn ($query) => $query->where('service_id', $serviceId)),
            ],
            'duration_months' => ['required', 'integer', Rule::in([1, 3, 12])],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'status' => ['required', 'string', Rule::in(array_keys(Order::STATUSES))],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Vui lòng nhập tên khách hàng.',
            'customer_zalo.required' => 'Vui lòng nhập số Zalo của khách hàng.',
            'service_id.required' => 'Vui lòng chọn dịch vụ.',
            'service_id.exists' => 'Dịch vụ không tồn tại.',
            'service_plan_id.exists' => 'Gói dịch vụ không thuộc dịch vụ đã chọn.',
            'duration_months.in' => 'Thời hạn đơn hàng phải là 1, 3 hoặc 12 tháng.',
            'price.required' => 'Vui lòng nhập giá trị đơn hàng.',
            'status.in' => 'Trạng thái đơn hàng không hợp lệ.',
        ];
    }
}
