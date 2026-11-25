<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\CatalogCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected CatalogCacheService $catalogCache
    ) {}

    /**
     * Render the homepage with active categories, filtered services, and FAQs.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->has('nhom') && ! $request->has('category')) {
            $query = $request->query();
            $query['category'] = $query['nhom'];
            unset($query['nhom']);

            return redirect()->route('home', array_filter($query), 301);
        }

        $categories = $this->catalogCache->getActiveCategories();
        $allServices = $this->catalogCache->getAllActiveServices();
        $faqs = $this->catalogCache->getActiveFaqs();
        $settings = Setting::getAllCached();

        $search = trim((string) $request->query('q', ''));
        $activeCategorySlug = trim((string) $request->query('category', ''));

        $selectedCategory = null;
        if ($activeCategorySlug !== '') {
            $selectedCategory = $categories->firstWhere('slug', $activeCategorySlug);
        }

        $services = $allServices;

        if ($selectedCategory) {
            $services = $services->where('category_id', $selectedCategory->id)->values();
        }

        if ($search !== '') {
            $needle = mb_strtolower($search, 'UTF-8');
            $services = $services->filter(function ($service) use ($needle): bool {
                $nameMatch = str_contains(mb_strtolower($service->name, 'UTF-8'), $needle);
                $shortDescMatch = $service->short_description
                    && str_contains(mb_strtolower($service->short_description, 'UTF-8'), $needle);

                return $nameMatch || $shortDescMatch;
            })->values();
        }

        return view('pages.home', [
            'categories' => $categories,
            'services' => $services,
            'totalActiveCount' => $allServices->count(),
            'faqs' => $faqs,
            'settings' => $settings,
            'search' => $search,
            'activeCategorySlug' => $selectedCategory?->slug ?? '',
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Render the warranty and service policy page.
     */
    public function policy(): View
    {
        return view('pages.policy', [
            'settings' => Setting::getAllCached(),
            'faqs' => $this->catalogCache->getActiveFaqs(),
        ]);
    }
}
