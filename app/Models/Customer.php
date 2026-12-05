<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'zalo_phone',
        'note',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->ordered();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('id');
    }

    /**
     * Resolve an existing customer (by explicit ID, matching Zalo phone, or exact name) or create a new one.
     */
    public static function resolveOrCreate(?int $customerId, string $name, ?string $zaloPhone = null): self
    {
        $cleanName = trim($name);
        $cleanPhone = trim((string) $zaloPhone);
        if ($cleanPhone === 'Ghi chú trực tiếp') {
            $cleanPhone = '';
        }

        if ($customerId) {
            $existing = static::query()->find($customerId);
            if ($existing) {
                // Fill missing phone if newly provided
                if ($cleanPhone !== '' && empty($existing->zalo_phone)) {
                    $existing->update(['zalo_phone' => $cleanPhone]);
                }

                return $existing;
            }
        }

        $phoneDigits = preg_replace('/[^0-9]/', '', $cleanPhone) ?? '';
        if (strlen($phoneDigits) >= 7) {
            $byPhone = static::query()
                ->where('zalo_phone', $cleanPhone)
                ->orWhere('zalo_phone', $phoneDigits)
                ->first();

            if ($byPhone) {
                return $byPhone;
            }
        }

        if ($cleanPhone === '' && $cleanName !== '') {
            $byName = static::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($cleanName, 'UTF-8')])
                ->first();

            if ($byName) {
                return $byName;
            }
        }

        return static::query()->create([
            'name' => $cleanName !== '' ? $cleanName : 'Khách hàng mới',
            'zalo_phone' => $cleanPhone !== '' ? $cleanPhone : null,
        ]);
    }
}
