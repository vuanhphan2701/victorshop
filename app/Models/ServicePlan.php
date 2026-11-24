<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServicePlan extends Model
{
    use HasFactory;

    public const TIER_BASIC = 'basic';
    public const TIER_PRO = 'pro';
    public const TIER_VIP = 'vip';

    public const TIERS = [
        self::TIER_BASIC => 'Basic (Tiết kiệm)',
        self::TIER_PRO => 'Pro (Phổ biến)',
        self::TIER_VIP => 'VIP (Cao cấp)',
    ];

    protected $fillable = [
        'service_id',
        'tier',
        'name',
        'description',
        'features',
        'price_1m',
        'price_3m',
        'price_12m',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'features' => 'array',
            'price_1m' => 'integer',
            'price_3m' => 'integer',
            'price_12m' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function getPriceForDuration(int $months): ?int
    {
        return match ($months) {
            1 => $this->price_1m,
            3 => $this->price_3m,
            12 => $this->price_12m,
            default => null,
        };
    }

    public static function formatVnd(?int $price): string
    {
        if ($price === null || $price <= 0) {
            return 'Liên hệ';
        }

        return number_format($price, 0, ',', '.') . 'đ';
    }

    public function getFormattedPrice1mAttribute(): string
    {
        return self::formatVnd($this->price_1m);
    }

    public function getFormattedPrice3mAttribute(): string
    {
        return self::formatVnd($this->price_3m);
    }

    public function getFormattedPrice12mAttribute(): string
    {
        return self::formatVnd($this->price_12m);
    }

    public function getFormattedPriceForDuration(int $months): string
    {
        return self::formatVnd($this->getPriceForDuration($months));
    }
}
