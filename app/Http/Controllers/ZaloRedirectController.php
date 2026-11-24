<?php

namespace App\Http\Controllers;

use App\Http\Requests\GoZaloRequest;
use App\Services\ZaloLeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ZaloRedirectController extends Controller
{
    public function __construct(
        protected ZaloLeadService $zaloLeadService
    ) {
    }

    /**
     * Validate request, record lead in database with server-verified price,
     * and return Zalo URL + sample message.
     */
    public function store(GoZaloRequest $request): JsonResponse|RedirectResponse
    {
        $payload = $this->zaloLeadService->recordAndBuildPayload(
            $request->validated(),
            $request
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($payload);
        }

        return redirect()->away($payload['zalo_url']);
    }
}
