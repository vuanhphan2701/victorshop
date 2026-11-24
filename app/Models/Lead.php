<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'service_id',
        'service_plan_id',
        'duration_months',
        'price_at_click',
        'ip',
        'user_agent',
        'referrer',
        'utm_source',
        'utm_campaign',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'service_id' => 'integer',
            'service_plan_id' => 'integer',
            'duration_months' => 'integer',
            'price_at_click' => 'integer',
            'created_at' => 'datetime',
        ];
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
        return $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
    }

    public function getFormattedPriceAtClickAttribute(): string
    {
        return ServicePlan::formatVnd($this->price_at_click);
    }
}
