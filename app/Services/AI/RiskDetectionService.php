<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Enums\Category;

class RiskDetectionService
{
    public function __construct(
        private ContextBuilder $context
    ) {}

    public function detect(): array
    {
        $risks = array_merge(
            $this->detectCriticalOverload(),
            $this->detectNoNearbyProviders(),
            $this->detectInactiveServices(),
            $this->detectUnresolvedBacklog(),
            $this->detectCategoryOverload(),
            $this->detectOpportunityShortage(),
            $this->detectProviderShortage()
        );

        usort($risks, fn ($a, $b) => ($b['severity'] ?? 0) <=> ($a['severity'] ?? 0));

        return [
            'risks' => $risks,
            'count' => count($risks),
            'critical_count' => count(array_filter($risks, fn ($r) => ($r['severity'] ?? 0) >= 80)),
            'highest_risk' => $risks[0] ?? null,
        ];
    }

    private function detectCriticalOverload(): array
    {
        $critical = $this->context->urgentRequests()->count();
        if ($critical < 2) return [];

        return [[
            'type' => 'critical_request_overload',
            'title' => 'Critical Request Overload',
            'description' => "{$critical} critical requests need immediate attention",
            'severity' => min($critical * 15, 100),
            'count' => $critical,
            'action' => 'Assign available providers to critical requests',
        ]];
    }

    private function detectNoNearbyProviders(): array
    {
        $requests = $this->context->openRequests();
        $services = $this->context->activeServices();
        $risks = [];

        foreach ($requests as $request) {
            if (!$request->location_lat || !$request->location_lng) continue;

            $nearby = $services->filter(function ($s) use ($request) {
                if (!$s->location_lat || !$s->location_lng) return false;
                return $this->haversine(
                    $request->location_lat, $request->location_lng,
                    $s->location_lat, $s->location_lng
                ) <= 10;
            });

            if ($nearby->isEmpty()) {
                $risks[] = [
                    'type' => 'no_nearby_providers',
                    'title' => 'No Nearby Providers',
                    'description' => "Request '{$request->title}' has no providers within 10km",
                    'severity' => 70,
                    'request_id' => $request->id,
                    'action' => 'Recruit providers in this area',
                ];
                break;
            }
        }

        return $risks;
    }

    private function detectInactiveServices(): array
    {
        $count = Service::where('availability_status', 'inactive')->count();
        if ($count < 3) return [];

        return [[
            'type' => 'inactive_services',
            'title' => 'Inactive Services',
            'description' => "{$count} services are marked as inactive",
            'severity' => min($count * 15, 75),
            'count' => $count,
            'action' => 'Contact inactive providers to reactivate services',
        ]];
    }

    private function detectUnresolvedBacklog(): array
    {
        $open = $this->context->openRequests()->count();
        $resolved = $this->context->resolvedRequestsCount();
        $total = $open + $resolved;

        if ($total === 0 || $open === 0) return [];
        $ratio = $open / $total;

        if ($ratio < 0.5) return [];

        $severity = match (true) {
            $ratio > 0.8 => 95,
            $ratio > 0.6 => 75,
            default => 50,
        };

        return [[
            'type' => 'unresolved_backlog',
            'title' => 'Unresolved Request Backlog',
            'description' => round($ratio * 100).'% of all requests are still open ('.$open.' open vs '.$resolved.' resolved)',
            'severity' => $severity,
            'open_count' => $open,
            'resolved_count' => $resolved,
            'ratio' => round($ratio, 2),
            'action' => 'Prioritize resolving open requests',
        ]];
    }

    private function detectCategoryOverload(): array
    {
        $overloaded = $this->context->categoryOverloadThreshold(5);
        $risks = [];

        foreach ($overloaded as $category => $count) {
            $servicesInCat = $this->context->activeServices()
                ->filter(fn ($s) => ($s->category?->value ?? '') === $category)
                ->count();

            if ($servicesInCat === 0 || ($count / max($servicesInCat, 1)) > 3) {
                $label = Category::tryFrom($category)?->label() ?? $category;
                $risks[] = [
                    'type' => 'category_overload',
                    'title' => "{$label} Category Overloaded",
                    'description' => "{$count} open requests but only {$servicesInCat} active services in {$label}",
                    'severity' => min($count * 12, 90),
                    'category' => $category,
                    'request_count' => $count,
                    'service_count' => $servicesInCat,
                    'action' => "Recruit more {$label} providers",
                ];
            }
        }

        return $risks;
    }

    private function detectOpportunityShortage(): array
    {
        $active = $this->context->activeOpportunities()->count();
        $total = $this->context->allRequests()->count();

        if ($active >= 5 || $total === 0) return [];

        $severity = match (true) {
            $active === 0 => 80,
            $active < 3 => 50,
            default => 0,
        };

        if ($severity === 0) return [];

        return [[
            'type' => 'opportunity_shortage',
            'title' => 'Opportunity Shortage',
            'description' => "Only {$active} active opportunities available for {$total} community members",
            'severity' => $severity,
            'active_count' => $active,
            'action' => 'Encourage posting jobs, training, and volunteer opportunities',
        ]];
    }

    private function detectProviderShortage(): array
    {
        $providers = $this->context->allProviders()->count();
        $residents = $this->context->allUsers()->filter(fn ($u) => $u->role === 'resident')->count();

        if ($residents === 0 || $providers > 0) return [];

        return [[
            'type' => 'provider_shortage',
            'title' => 'No Service Providers',
            'description' => 'No service providers registered in the community',
            'severity' => 100,
            'action' => 'Immediately recruit service providers',
        ]];
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
