<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Opportunity;
use App\Models\Event;

class StatisticsService
{
    public function __construct(
        private ContextBuilder $context
    ) {}

    public function topCategories(string $entityType = 'request', int $limit = 10): array
    {
        $model = $entityType === 'service' ? Service::class : Request::class;
        return $model::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => [
                'category' => $r->category instanceof \App\Enums\Category ? $r->category->value : $r->category,
                'count' => (int) $r->count,
            ])
            ->toArray();
    }

    public function growthRate(string $entityType, int $daysAgo = 30): float
    {
        $model = match ($entityType) {
            'service' => Service::class,
            'request' => Request::class,
            default => null,
        };
        if (!$model) return 0;

        $now = $model::where('created_at', '>=', now()->subDays($daysAgo))->count();
        $before = $model::whereBetween('created_at', [now()->subDays($daysAgo * 2), now()->subDays($daysAgo)])->count();

        if ($before === 0) return $now > 0 ? 100 : 0;
        return round((($now - $before) / $before) * 100, 1);
    }

    public function resolutionRate(): array
    {
        $total = Request::count();
        $resolved = Request::where('status', 'resolved')->count();
        $open = Request::whereIn('status', ['open', 'in_progress'])->count();

        return [
            'rate' => $total > 0 ? round(($resolved / $total) * 100, 1) : 0,
            'resolved' => $resolved,
            'open' => $open,
            'total' => $total,
        ];
    }

    public function providerActivity(): array
    {
        return User::where('role', 'provider')
            ->withCount(['services', 'opportunities', 'events'])
            ->orderBy('services_count', 'desc')
            ->limit(10)
            ->get()
            ->map(fn ($u) => [
                'name' => $u->name,
                'services' => $u->services_count,
                'opportunities' => $u->opportunities_count,
                'events' => $u->events_count,
                'total' => $u->services_count + $u->opportunities_count + $u->events_count,
            ])
            ->toArray();
    }

    public function userActivity(): array
    {
        return User::withCount(['requests', 'activityLogs'])
            ->orderBy('requests_count', 'desc')
            ->limit(10)
            ->get()
            ->map(fn ($u) => [
                'name' => $u->name,
                'requests' => $u->requests_count,
                'activities' => $u->activity_logs_count,
                'total' => $u->requests_count + $u->activity_logs_count,
            ])
            ->toArray();
    }

    public function urgencyPercentages(): array
    {
        $total = Request::count();
        if ($total === 0) return [];

        return Request::selectRaw('urgency_level, COUNT(*) as count')
            ->groupBy('urgency_level')
            ->get()
            ->map(fn ($r) => [
                'level' => $r->urgency_level instanceof \App\Enums\UrgencyLevel ? $r->urgency_level->value : $r->urgency_level,
                'count' => (int) $r->count,
                'percentage' => round(($r->count / $total) * 100, 1),
            ])
            ->toArray();
    }

    public function statusDistribution(): array
    {
        return [
            'services' => Service::selectRaw('availability_status, COUNT(*) as count')
                ->groupBy('availability_status')
                ->pluck('count', 'availability_status')
                ->toArray(),
            'requests' => Request::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'opportunities' => Opportunity::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'events' => Event::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
        ];
    }

    public function weeklyTrend(int $weeks = 8): array
    {
        $results = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $start = now()->subWeeks($i)->startOfWeek();
            $end = now()->subWeeks($i)->endOfWeek();
            $results[] = [
                'week' => $start->format('Y-m-d'),
                'label' => $start->format('M d'),
                'requests' => Request::whereBetween('created_at', [$start, $end])->count(),
                'services' => Service::whereBetween('created_at', [$start, $end])->count(),
                'activities' => ActivityLog::whereBetween('created_at', [$start, $end])->count(),
            ];
        }
        return $results;
    }
}
