<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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

    public const SOURCES = [
        'MMO Store' => 'MMO Store',
        'Infinity AI Store' => 'Infinity AI Store',
    ];

    protected $hidden = [
        'cost_price',
        'note',
        'source',
    ];

    protected $fillable = [
        'code',
        'customer_id',
        'customer_name',
        'customer_zalo',
        'service_id',
        'service_plan_id',
        'duration_months',
        'cost_price',
        'price',
        'status',
        'note',
        'purchased_at',
        'expires_at',
        'no_warranty',
        'source',
        'paid_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'service_id' => 'integer',
            'service_plan_id' => 'integer',
            'duration_months' => 'integer',
            'cost_price' => 'integer',
            'price' => 'integer',
            'purchased_at' => 'datetime',
            'expires_at' => 'datetime',
            'no_warranty' => 'boolean',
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

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withTrashed();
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

    public function getFormattedCostPriceAttribute(): string
    {
        return number_format((int) $this->cost_price, 0, ',', '.').'đ';
    }

    public function getProfitAttribute(): int
    {
        return (int) $this->price - (int) $this->cost_price;
    }

    public function getFormattedProfitAttribute(): string
    {
        $profit = $this->profit;
        $prefix = $profit < 0 ? '-' : '';

        return $prefix.number_format(abs($profit), 0, ',', '.').'đ';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Return privacy-masked customer name for public order lookup (e.g. "Anh Minh" -> "An* ***h").
     */
    public function getMaskedCustomerNameAttribute(): string
    {
        $name = trim((string) $this->customer_name);
        $len = mb_strlen($name, 'UTF-8');
        if ($len <= 2) {
            return mb_substr($name, 0, 1, 'UTF-8').'*';
        }

        return mb_substr($name, 0, 2, 'UTF-8').str_repeat('*', min(5, $len - 2)).mb_substr($name, -1, 1, 'UTF-8');
    }

    /**
     * Return privacy-masked Zalo / phone number (e.g. "0988776655" -> "098****655").
     */
    public function getMaskedCustomerZaloAttribute(): string
    {
        $zalo = trim((string) $this->customer_zalo);
        $digits = preg_replace('/[^0-9]/', '', $zalo) ?? '';
        if (strlen($digits) >= 7) {
            return substr($digits, 0, 3).'****'.substr($digits, -3);
        }

        return 'Đã xác thực';
    }

    /**
     * Calculate estimated warranty / package expiration date based on explicit expires_at, or purchased_at and plan duration.
     */
    public function getExpiresAtAttribute(?string $value = null): ?Carbon
    {
        if (! empty($value)) {
            return Carbon::parse($value);
        }

        if (! empty($this->attributes['expires_at'])) {
            return Carbon::parse($this->attributes['expires_at']);
        }

        $start = $this->purchased_at ?? $this->created_at;
        if (! $start) {
            return null;
        }

        $label = mb_strtolower((string) ($this->servicePlan?->duration_label ?? ''), 'UTF-8');
        if ($label !== '') {
            if (str_contains($label, 'vĩnh viễn') || str_contains($label, 'trọn đời')) {
                return null;
            }
            if (preg_match('/(\d+)\s*ngày/u', $label, $m)) {
                return $start->copy()->addDays((int) $m[1]);
            }
            if (preg_match('/(\d+)\s*tháng/u', $label, $m)) {
                return $start->copy()->addMonths((int) $m[1]);
            }
            if (preg_match('/(\d+)\s*năm/u', $label, $m)) {
                return $start->copy()->addYears((int) $m[1]);
            }
        }

        $months = max(1, (int) ($this->duration_months ?: 1));

        return $start->copy()->addMonths($months);
    }

    public function isWarrantyActive(): bool
    {
        if ($this->status === self::STATUS_CANCELLED || $this->no_warranty) {
            return false;
        }

        $expiresAt = $this->expires_at;
        if ($expiresAt === null) {
            return true;
        }

        return $expiresAt->endOfDay()->isFuture();
    }
}
