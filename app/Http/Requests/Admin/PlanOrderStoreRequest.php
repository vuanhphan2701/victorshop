<?php

namespace App\Http\Requests\Admin;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PlanOrderStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('access-admin');
    }

    protected function prepareForValidation(): void
    {
        $rawCostPrice = $this->input('cost_price');
        $cleanedCostPrice = $rawCostPrice !== null && $rawCostPrice !== ''
            ? preg_replace('/[^0-9]/', '', (string) $rawCostPrice)
            : '';

        $rawPrice = $this->input('price');
        $cleanedPrice = $rawPrice !== null && $rawPrice !== ''
            ? preg_replace('/[^0-9]/', '', (string) $rawPrice)
            : '';

        $this->merge([
            'code' => trim((string) $this->input('code', '')) ?: null,
            'expires_at' => trim((string) $this->input('expires_at', '')) ?: null,
            'no_warranty' => $this->boolean('no_warranty'),
            'source' => trim((string) $this->input('source', '')) ?: null,
            'cost_price' => $cleanedCostPrice === '' ? 0 : (int) $cleanedCostPrice,
            'price' => $cleanedPrice === '' ? null : (int) $cleanedPrice,
            'decrement_stock' => $this->boolean('decrement_stock', true),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['nullable', 'string', 'max:32', Rule::unique('orders', 'code')],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_zalo' => ['nullable', 'string', 'max:50'],
            'purchased_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:purchased_at'],
            'no_warranty' => ['nullable', 'boolean'],
            'source' => ['nullable', 'string', Rule::in(array_keys(Order::SOURCES))],
            'cost_price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'note' => ['nullable', 'string', 'max:5000'],
            'decrement_stock' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.unique' => 'Mã đơn hàng này đã tồn tại. Vui lòng nhập mã khác hoặc để trống để tự sinh.',
            'customer_name.required' => 'Vui lòng nhập thông tin người đã mua.',
            'purchased_at.date' => 'Thời gian đã mua không đúng định dạng ngày tháng năm.',
            'expires_at.date' => 'Thời hạn không đúng định dạng ngày tháng năm.',
            'expires_at.after_or_equal' => 'Thời hạn phải lớn hơn hoặc bằng thời gian đã mua.',
        ];
    }
}
