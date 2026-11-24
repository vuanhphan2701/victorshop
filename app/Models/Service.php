<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'logo_path',
        'short_description',
        'description',
        'badge',
        'sort_order',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = static::generateUniqueSlug($service->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        if ($baseSlug === '') {
            $baseSlug = 'dich-vu';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function plans(): HasMany
    {
        return $this->hasMany(ServicePlan::class)->ordered();
    }

    public function activePlans(): HasMany
    {
        return $this->hasMany(ServicePlan::class)->active()->ordered();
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

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo_path)) {
            return null;
        }

        if (filter_var($this->logo_path, FILTER_VALIDATE_URL)) {
            return $this->logo_path;
        }

        return asset('storage/' . ltrim($this->logo_path, '/'));
    }

    public function getInitialLetterAttribute(): string
    {
        $trimmed = trim($this->name);
        if ($trimmed === '') {
            return 'V';
        }

        return mb_strtoupper(mb_substr($trimmed, 0, 1, 'UTF-8'), 'UTF-8');
    }

    public function getMinPriceAttribute(): ?int
    {
        $plans = $this->relationLoaded('activePlans')
            ? $this->activePlans
            : ($this->relationLoaded('plans') ? $this->plans->where('is_active', true) : $this->activePlans()->get());

        $prices = [];
        foreach ($plans as $plan) {
            foreach ([$plan->price_1m, $plan->price_3m, $plan->price_12m] as $price) {
                if ($price !== null && $price > 0) {
                    $prices[] = (int) $price;
                }
            }
        }

        return empty($prices) ? null : min($prices);
    }

    public function getFormattedMinPriceAttribute(): string
    {
        $minPrice = $this->min_price;

        if ($minPrice === null) {
            return 'Liên hệ';
        }

        return 'Từ ' . number_format($minPrice, 0, ',', '.') . 'đ';
    }
}
