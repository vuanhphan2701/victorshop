<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display service details and its active Basic / Pro / VIP plans.
     */
    public function show(string $slug): View
    {
        $service = Service::query()
            ->active()
            ->whereHas('category', fn ($q) => $q->active())
            ->with([
                'category:id,name,slug',
                'activePlans',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedServices = Service::query()
            ->active()
            ->whereHas('category', fn ($q) => $q->active())
            ->with(['category:id,name,slug', 'activePlans'])
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->ordered()
            ->limit(4)
            ->get();

        return view('pages.service-show', [
            'service' => $service,
            'plans' => $service->activePlans,
            'relatedServices' => $relatedServices,
            'settings' => Setting::getAllCached(),
        ]);
    }
}
