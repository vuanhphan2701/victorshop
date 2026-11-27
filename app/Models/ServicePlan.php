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
        'image_path',
        'duration_label',
        'warranty_label',
        'description',
        'features',
        'price_1m',
        'price_3m',
        'price_12m',
        'stock',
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
            'stock' => 'integer',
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

    /**
     * Return plan-specific image URL if uploaded, otherwise fallback to parent Service logo URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! empty($this->image_path)) {
            if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
                return $this->image_path;
            }

            return asset('storage/'.ltrim($this->image_path, '/'));
        }

        return $this->service?->logo_url;
    }

    /**
     * Safely decrement stock by 1 only when stock is finite and strictly greater than 0.
     * Prevents race conditions or negative stock values.
     */
    public function safeDecrementStock(): bool
    {
        if ($this->stock === null || $this->stock <= 0) {
            return false;
        }

        $affected = static::query()
            ->where('id', $this->id)
            ->whereNotNull('stock')
            ->where('stock', '>', 0)
            ->decrement('stock');

        if ($affected > 0) {
            $this->stock = max(0, (int) $this->stock - 1);

            return true;
        }

        return false;
    }

    /**
     * Check whether the plan is currently out of stock (stock explicitly set to 0).
     */
    public function isOutOfStock(): bool
    {
        return $this->stock !== null && $this->stock <= 0;
    }

    /**
     * Human-readable stock label for UI display.
     */
    public function getStockDisplayAttribute(): string
    {
        if ($this->stock === null) {
            return 'Còn hàng: ∞';
        }

        if ($this->stock > 0) {
            return 'Còn lại: '.number_format($this->stock, 0, ',', '.');
        }

        return 'Tạm hết hàng';
    }

    /**
     * Check if this plan supports multi-duration switching (has 3m or 12m price distinct from 1m).
     */
    public function hasMultipleDurations(): bool
    {
        return ($this->price_3m !== null && $this->price_3m > 0)
            || ($this->price_12m !== null && $this->price_12m > 0);
    }

    /**
     * Get the primary price of the plan (falls back across 1m, 3m, 12m).
     */
    public function getPrimaryPriceAttribute(): ?int
    {
        foreach ([$this->price_1m, $this->price_3m, $this->price_12m] as $price) {
            if ($price !== null && $price > 0) {
                return (int) $price;
            }
        }

        return null;
    }

    public function getFormattedPrimaryPriceAttribute(): string
    {
        return self::formatVnd($this->primary_price);
    }

    public function getPriceForDuration(?int $months = null): ?int
    {
        if ($months !== null) {
            $matched = match ($months) {
                1 => $this->price_1m,
                3 => $this->price_3m,
                12 => $this->price_12m,
                default => null,
            };

            if ($matched !== null && $matched > 0) {
                return (int) $matched;
            }
        }

        return $this->primary_price;
    }

    public static function formatVnd(?int $price): string
    {
        if ($price === null || $price <= 0) {
            return 'Liên hệ';
        }

        return number_format($price, 0, ',', '.').'đ';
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

    public function getFormattedPriceForDuration(?int $months = null): string
    {
        return self::formatVnd($this->getPriceForDuration($months));
    }
}
