<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic sitemap.xml for SEO.
     */
    public function index(): Response
    {
        $services = Service::query()
            ->active()
            ->whereHas('category', fn ($q) => $q->active())
            ->ordered()
            ->select(['slug', 'updated_at'])
            ->get();

        $xml = view('pages.sitemap', [
            'services' => $services,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
