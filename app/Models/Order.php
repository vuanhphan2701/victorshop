<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_PAID = 'paid';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_NEW => 'Đơn mới',
        self::STATUS_CONTACTED => 'Đã liên hệ',
        self::STATUS_PAID => 'Đã thanh toán',
        self::STATUS_DELIVERED => 'Đã bàn giao',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    protected $fillable = [
        'code',
        'customer_name',
        'customer_zalo',
        'service_id',
        'service_plan_id',
        'duration_months',
        'price',
        'status',
        'note',
        'purchased_at',
        'paid_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'service_plan_id' => 'integer',
            'duration_months' => 'integer',
            'price' => 'integer',
            'purchased_at' => 'datetime',
            'paid_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->code)) {
                $order->code = static::generateUniqueCode();
            }
            if (empty($order->purchased_at)) {
                $order->purchased_at = now();
            }
        });
    }

    public static function generateUniqueCode(): string
    {
        $prefix = 'VS'.date('y');
        $lastOrders = static::withTrashed()
            ->where('code', 'like', $prefix.'%')
            ->pluck('code');

        $maxNumber = 0;
        foreach ($lastOrders as $existingCode) {
            if (preg_match('/^VS\d{2}(\d+)$/', (string) $existingCode, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (static::withTrashed()->where('code', $code)->exists());

        return $code;
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function servicePlan(): BelongsTo
    {
        return $this->belongsTo(ServicePlan::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByRaw('COALESCE(purchased_at, created_at) DESC')->orderBy('id', 'desc');
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format((int) $this->price, 0, ',', '.').'đ';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
