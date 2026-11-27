<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Setting;
use Illuminate\Http\Request;

class ZaloLeadService
{
    /**
     * Record a Zalo click lead and build the Zalo URL + prefilled message.
     *
     * @param  array<string, mixed>  $validated
     * @return array{zalo_url: string, zalo_phone: string, message: string, lead_id: int}
     */
    public function recordAndBuildPayload(array $validated, Request $request): array
    {
        $service = null;
        $plan = null;
        $duration = isset($validated['duration']) ? (int) $validated['duration'] : null;
        $priceAtClick = null;

        if (! empty($validated['service_plan_id'])) {
            $plan = ServicePlan::query()
                ->with('service.category')
                ->where('is_active', true)
                ->find($validated['service_plan_id']);

            if ($plan && $plan->service && $plan->service->is_active && (! $plan->service->category || $plan->service->category->is_active)) {
                $service = $plan->service;
                $duration = in_array($duration, [1, 3, 12], true) ? $duration : 1;
                $priceAtClick = $plan->getPriceForDuration($duration);
            } else {
                $plan = null;
                $duration = null;
            }
        } elseif (! empty($validated['service_id'])) {
            $service = Service::query()
                ->active()
                ->whereHas('category', fn ($q) => $q->active())
                ->find($validated['service_id']);
        }

        $lead = Lead::query()->create([
            'service_id' => $service?->id,
            'service_plan_id' => $plan?->id,
            'duration_months' => $plan ? $duration : null,
            'price_at_click' => $priceAtClick,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'referrer' => mb_substr((string) ($validated['referrer'] ?? $request->headers->get('referer', '')), 0, 500) ?: null,
            'utm_source' => $validated['utm_source'] ?? null,
            'utm_campaign' => $validated['utm_campaign'] ?? null,
            'created_at' => now(),
        ]);

        $rawPhone = (string) Setting::getValue('zalo_phone', (string) env('ZALO_PHONE', '0901809114'));
        $zaloPhone = preg_replace('/[^0-9]/', '', $rawPhone) ?: '0901809114';
        $zaloUrl = 'https://zalo.me/'.$zaloPhone;

        $message = $this->buildMessage($service, $plan, $duration, $priceAtClick);

        return [
            'zalo_url' => $zaloUrl,
            'zalo_phone' => $zaloPhone,
            'message' => $message,
            'lead_id' => $lead->id,
        ];
    }

    /**
     * Build the exact Vietnamese sample message required by VictorShop.
     */
    public function buildMessage(?Service $service, ?ServicePlan $plan, ?int $duration, ?int $priceAtClick): string
    {
        if ($service && $plan && $priceAtClick !== null && $priceAtClick > 0) {
            $formattedPrice = ServicePlan::formatVnd($priceAtClick);

            // If plan has a specific duration_label (e.g. "7 ngày", "1 năm") and doesn't use the 1/3/12 switcher
            if (! empty($plan->duration_label) && ! $plan->hasMultipleDurations()) {
                return "Chào VictorShop, mình muốn mua {$service->name} gói {$plan->name} ({$plan->duration_label}), giá {$formattedPrice}.";
            }

            $months = $duration ?: 1;

            return "Chào VictorShop, mình muốn mua {$service->name} gói {$plan->name} {$months} tháng, giá {$formattedPrice}.";
        }

        if ($service) {
            return "Mình muốn hỏi giá {$service->name}";
        }

        return 'Chào VictorShop, mình cần tư vấn mua gói dịch vụ tài khoản số.';
    }
}
