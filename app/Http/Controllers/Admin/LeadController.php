<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $serviceId = $request->integer('service_id');
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $leads = Lead::query()
            ->with(['service:id,name,slug', 'servicePlan:id,name,tier'])
            ->when($serviceId > 0, fn (Builder $q) => $q->where('service_id', $serviceId))
            ->when($dateFrom !== '', fn (Builder $q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== '', fn (Builder $q) => $q->whereDate('created_at', '<=', $dateTo))
            ->ordered()
            ->paginate(30)
            ->withQueryString();

        $services = Service::query()->ordered()->get(['id', 'name']);

        return view('admin.leads.index', [
            'leads' => $leads,
            'services' => $services,
            'filters' => [
                'service_id' => $serviceId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }
}
