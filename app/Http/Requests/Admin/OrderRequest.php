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
        $rawCostPrice = $this->input('cost_price', 0);
        $cleanedCostPrice = preg_replace('/[^0-9]/', '', (string) $rawCostPrice);

        $rawPrice = $this->input('price', 0);
        $cleanedPrice = preg_replace('/[^0-9]/', '', (string) $rawPrice);

        $this->merge([
            'cost_price' => $cleanedCostPrice === '' ? 0 : (int) $cleanedCostPrice,
            'price' => $cleanedPrice === '' ? 0 : (int) $cleanedPrice,
            'code' => trim((string) $this->input('code', '')) ?: null,
            'customer_zalo' => trim((string) $this->input('customer_zalo', '')),
            'duration_months' => $this->integer('duration_months', 1) ?: 1,
            'status' => trim((string) $this->input('status', '')) ?: Order::STATUS_DELIVERED,
            'expires_at' => trim((string) $this->input('expires_at', '')) ?: null,
            'no_warranty' => $this->boolean('no_warranty'),
            'source' => trim((string) $this->input('source', '')) ?: null,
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
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_zalo' => ['nullable', 'string', 'max:50'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'service_plan_id' => [
                'nullable',
                'integer',
                Rule::exists('service_plans', 'id')->where(fn ($query) => $query->where('service_id', $serviceId)),
            ],
            'duration_months' => ['nullable', 'integer', Rule::in([1, 3, 12])],
            'cost_price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'status' => ['nullable', 'string', Rule::in(array_keys(Order::STATUSES))],
            'purchased_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:purchased_at'],
            'no_warranty' => ['nullable', 'boolean'],
            'source' => ['nullable', 'string', Rule::in(array_keys(Order::SOURCES))],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.unique' => 'Mã đơn hàng này đã tồn tại trên hệ thống.',
            'customer_name.required' => 'Vui lòng nhập tên người mua.',
            'customer_zalo.required' => 'Vui lòng nhập số Zalo / SĐT của người mua.',
            'service_id.required' => 'Vui lòng chọn dịch vụ.',
            'service_id.exists' => 'Dịch vụ không tồn tại.',
            'service_plan_id.exists' => 'Gói dịch vụ không thuộc dịch vụ đã chọn.',
            'duration_months.in' => 'Thời hạn đơn hàng phải là 1, 3 hoặc 12 tháng.',
            'price.required' => 'Vui lòng nhập giá trị đơn hàng.',
            'status.in' => 'Trạng thái đơn hàng không hợp lệ.',
            'purchased_at.date' => 'Thời gian đã mua không đúng định dạng ngày tháng năm.',
            'expires_at.date' => 'Thời hạn không đúng định dạng ngày tháng năm.',
            'expires_at.after_or_equal' => 'Thời hạn phải lớn hơn hoặc bằng thời gian đã mua.',
            'source.in' => 'Nguồn nhập không hợp lệ.',
        ];
    }
}
