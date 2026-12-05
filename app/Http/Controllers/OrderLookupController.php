<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderLookupController extends Controller
{
    /**
     * Public Order & Warranty lookup by Order Code (e.g. VS260001) or Customer Zalo / Phone number.
     * Masks personal details and never exposes internal admin notes.
     */
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $orders = collect();
        $errorMessage = null;

        if ($query !== '') {
            $cleanedPhone = preg_replace('/[^0-9]/', '', $query) ?? '';
            $isCodeQuery = str_starts_with(mb_strtoupper($query, 'UTF-8'), 'VS') || strlen($cleanedPhone) < 8;

            if ($isCodeQuery && mb_strlen($query, 'UTF-8') < 4) {
                $errorMessage = 'Vui lòng nhập đầy đủ Mã đơn hàng (ví dụ: VS260001) hoặc Số điện thoại Zalo (tối thiểu 8 chữ số).';
            } elseif (! $isCodeQuery && strlen($cleanedPhone) < 8) {
                $errorMessage = 'Vui lòng nhập tối thiểu 8 chữ số điện thoại Zalo hoặc nhập chính xác Mã đơn hàng.';
            } else {
                $orders = Order::query()
                    ->with(['service:id,name,slug,logo_path', 'servicePlan:id,name,duration_label,warranty_label'])
                    ->where(function (Builder $q) use ($query, $cleanedPhone): void {
                        $q->whereRaw('LOWER(code) = ?', [mb_strtolower($query, 'UTF-8')]);

                        if (strlen($cleanedPhone) >= 8) {
                            $q->orWhere('customer_zalo', $query)
                                ->orWhere('customer_zalo', $cleanedPhone)
                                ->orWhereHas('customer', function (Builder $cq) use ($query, $cleanedPhone): void {
                                    $cq->where('zalo_phone', $query)
                                        ->orWhere('zalo_phone', $cleanedPhone);
                                });
                        }
                    })
                    ->ordered()
                    ->limit(15)
                    ->get();
            }
        }

        return view('pages.order-lookup', [
            'query' => $query,
            'orders' => $orders,
            'errorMessage' => $errorMessage,
            'settings' => Setting::getAllCached(),
        ]);
    }
}
