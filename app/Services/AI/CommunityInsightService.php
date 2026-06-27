<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Models\User;
use App\Enums\Category;

class CommunityInsightService
{
    public function __construct(
        private ContextBuilder $context
    ) {}

    public function all(): array
    {
        return [
            'most_requested_category' => $this->mostRequestedCategory(),
            'most_active_service' => $this->mostActiveService(),
            'fastest_growing_category' => $this->fastestGrowingCategory(),
            'community_activity_level' => $this->communityActivityLevel(),
            'top_providers' => $this->topProviders(),
            'most_active_users' => $this->mostActiveUsers(),
            'service_distribution' => $this->serviceDistribution(),
            'request_trend' => $this->requestTrend(),
        ];
    }

    public function mostRequestedCategory(): ?array
    {
        $counts = $this->context->requestCountByCategory();
        if (empty($counts)) return null;

        arsort($counts);
        $top = array_key_first($counts);
        $total = array_sum($counts);

        return [
            'category' => $top,
            'count' => $counts[$top],
            'percentage' => $total > 0 ? round(($counts[$top] / $total) * 100, 1) : 0,
            'label' => Category::tryFrom($top)?->label() ?? $top,
        ];
    }

    public function mostActiveService(): ?array
    {
        $service = Service::active()->verified()
            ->whereHas('user', fn ($q) => $q->where('role', 'provider'))
            ->with('user')
            ->latest()
            ->first();

        if (!$service) return null;

        return [
            'id' => $service->id,
            'title' => $service->title,
            'category' => $service->category?->label() ?? '',
            'provider' => $service->user?->name ?? 'Unknown',
            'verification' => $service->verification_status?->label() ?? '',
        ];
    }

    public function fastestGrowingCategory(): ?array
    {
        $lastMonth = now()->subMonth();
        $twoMonthsAgo = now()->subMonths(2);

        $recent = Request::where('created_at', '>=', $lastMonth)
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        $previous = Request::whereBetween('created_at', [$twoMonthsAgo, $lastMonth])
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        if (empty($recent)) return null;

        $growthRates = [];
        foreach ($recent as $cat => $count) {
            $prev = $previous[$cat] ?? 0;
            $rate = $prev > 0 ? (($count - $prev) / $prev) * 100 : ($count > 0 ? 100 : 0);
            $growthRates[$cat] = $rate;
        }

        arsort($growthRates);
        $top = array_key_first($growthRates);

        return [
            'category' => $top,
            'growth_rate' => round($growthRates[$top], 1),
            'current_count' => $recent[$top] ?? 0,
            'label' => Category::tryFrom($top)?->label() ?? $top,
        ];
    }

    public function communityActivityLevel(): array
    {
        $recentLogs = $this->context->recentActivityLogs(24);
        $count = $recentLogs->count();

        return [
            'actions_last_24h' => $count,
            'level' => match (true) {
                $count >= 20 => 'Very Active',
                $count >= 10 => 'Active',
                $count >= 5 => 'Moderate',
                $count >= 1 => 'Quiet',
                default => 'Inactive',
            },
        ];
    }

    public function topProviders(int $limit = 5): array
    {
        return User::where('role', 'provider')
            ->withCount('services')
            ->whereRaw('(select count(*) from "services" where "users"."id" = "services"."user_id") > 0')
            ->orderBy('services_count', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn ($u) => [
                'name' => $u->name,
                'services_count' => $u->services_count,
            ])
            ->toArray();
    }

    public function mostActiveUsers(int $limit = 5): array
    {
        return User::withCount(['requests', 'activityLogs'])
            ->orderByRaw('(requests_count + activity_logs_count) DESC')
            ->limit($limit)
            ->get()
            ->map(fn ($u) => [
                'name' => $u->name,
                'requests' => $u->requests_count,
                'activities' => $u->activity_logs_count,
                'total_actions' => $u->requests_count + $u->activity_logs_count,
            ])
            ->toArray();
    }

    public function serviceDistribution(): array
    {
        $services = $this->context->activeServices();
        $total = $services->count();
        if ($total === 0) return [];

        return $services->groupBy(fn ($s) => $s->category?->label() ?? 'أخرى')
            ->map(fn ($items, $label) => [
                'category' => $label,
                'count' => $items->count(),
                'percentage' => round(($items->count() / $total) * 100, 1),
            ])
            ->values()
            ->toArray();
    }

    public function requestTrend(): array
    {
        $now = now();
        $trends = [];
        foreach (range(6, 0) as $i) {
            $start = $now->copy()->subMonths($i)->startOfMonth();
            $end = $now->copy()->subMonths($i)->endOfMonth();
            $trends[] = [
                'month' => $start->format('M Y'),
                'count' => Request::whereBetween('created_at', [$start, $end])->count(),
            ];
        }
        return $trends;
    }
}
