<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CatalogCacheService
{
    public const KEY_ACTIVE_CATEGORIES = 'victorshop:catalog:categories';

    public const KEY_ACTIVE_SERVICES = 'victorshop:catalog:services';

    public const KEY_ACTIVE_FAQS = 'victorshop:catalog:faqs';

    public const TTL_SECONDS = 3600;

    /**
     * Get all active categories ordered, with count of active services.
     */
    public function getActiveCategories(): Collection
    {
        return Cache::remember(self::KEY_ACTIVE_CATEGORIES, self::TTL_SECONDS, function (): Collection {
            return Category::query()
                ->active()
                ->ordered()
                ->withCount(['services as active_services_count' => fn ($q) => $q->active()])
                ->get();
        });
    }

    /**
     * Get all active services (belonging to an active category) with eager-loaded category and activePlans.
     */
    public function getAllActiveServices(): Collection
    {
        return Cache::remember(self::KEY_ACTIVE_SERVICES, self::TTL_SECONDS, function (): Collection {
            return Service::query()
                ->active()
                ->whereHas('category', fn ($q) => $q->active())
                ->with([
                    'category:id,name,slug,sort_order',
                    'activePlans',
                ])
                ->ordered()
                ->get();
        });
    }

    /**
     * Get active FAQs ordered.
     */
    public function getActiveFaqs(): Collection
    {
        return Cache::remember(self::KEY_ACTIVE_FAQS, self::TTL_SECONDS, function (): Collection {
            return Faq::query()
                ->active()
                ->ordered()
                ->get();
        });
    }

    /**
     * Clear all catalog and settings cache when admin updates data.
     */
    public static function flushAll(): void
    {
        Cache::forget(self::KEY_ACTIVE_CATEGORIES);
        Cache::forget(self::KEY_ACTIVE_SERVICES);
        Cache::forget(self::KEY_ACTIVE_FAQS);
        Setting::clearCache();
    }
}
