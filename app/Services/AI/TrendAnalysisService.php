<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Models\ActivityLog;
use App\Enums\Category;
use Illuminate\Support\Facades\DB;

class TrendAnalysisService
{
    public function __construct(
        private ContextBuilder $context
    ) {}

    public function analyze(): array
    {
        return [
            'today' => $this->periodAnalysis(now()->startOfDay(), now()),
            'this_week' => $this->periodAnalysis(now()->startOfWeek(), now()),
            'this_month' => $this->periodAnalysis(now()->startOfMonth(), now()),
            'last_month' => $this->periodAnalysis(now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()),
            'demand_trends' => $this->demandTrends(),
            'category_activity' => $this->categoryActivity(),
            'patterns' => $this->detectPatterns(),
        ];
    }

    public function periodAnalysis(string $start, string $end): array
    {
        return [
            'requests' => Request::whereBetween('created_at', [$start, $end])->count(),
            'services' => Service::whereBetween('created_at', [$start, $end])->count(),
            'activities' => ActivityLog::whereBetween('created_at', [$start, $end])->count(),
            'resolved' => Request::whereBetween('updated_at', [$start, $end])
                ->where('status', 'resolved')
                ->count(),
        ];
    }

    public function demandTrends(): array
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();
        $twoMonthsAgo = now()->subMonths(2)->startOfMonth();

        $current = Request::where('created_at', '>=', $thisMonth)->count();
        $previous = Request::whereBetween('created_at', [$lastMonth, $thisMonth])->count();
        $older = Request::whereBetween('created_at', [$twoMonthsAgo, $lastMonth])->count();

        $segments = [
            'current' => $current,
            'previous' => $previous,
            'older' => $older,
        ];

        $direction = 'stable';
        $changePercent = 0;

        if ($previous > 0) {
            $changePercent = round((($current - $previous) / $previous) * 100, 1);
            $direction = match (true) {
                $changePercent > 20 => 'increasing',
                $changePercent > 5 => 'slightly_increasing',
                $changePercent < -20 => 'decreasing',
                $changePercent < -5 => 'slightly_decreasing',
                default => 'stable',
            };
        }

        return array_merge($segments, [
            'direction' => $direction,
            'change_percent' => $changePercent,
            'label' => $this->trendLabel($direction),
        ]);
    }

    public function categoryActivity(): array
    {
        $categories = Category::cases();
        $result = [];

        foreach ($categories as $cat) {
            $value = $cat->value;
            $total = Request::where('category', $value)->count();
            $recent = Request::where('category', $value)
                ->where('created_at', '>=', now()->subDays(7))
                ->count();
            $services = Service::active()->where('category', $value)->count();

            $result[] = [
                'category' => $value,
                'label' => $cat->label(),
                'total_requests' => $total,
                'recent_requests' => $recent,
                'active_services' => $services,
                'status' => match (true) {
                    $recent > 5 && $services < 3 => 'overloaded',
                    $recent > 3 => 'busy',
                    $recent === 0 && $total > 0 => 'inactive_recently',
                    $total === 0 => 'no_activity',
                    default => 'normal',
                },
            ];
        }

        return $result;
    }

    public function detectPatterns(): array
    {
        $patterns = [];

        $weeklyRequests = Request::where('created_at', '>=', now()->subDays(7))->count();
        $prevWeeklyRequests = Request::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();

        if ($weeklyRequests > $prevWeeklyRequests * 1.3) {
            $patterns[] = [
                'type' => 'increasing_demand',
                'description' => 'Request volume is increasing significantly compared to last week',
                'change' => round((($weeklyRequests - $prevWeeklyRequests) / max($prevWeeklyRequests, 1)) * 100, 0),
            ];
        }

        $critical = $this->context->urgentRequests()->count();
        if ($critical > 3) {
            $patterns[] = [
                'type' => 'high_critical_load',
                'description' => "{$critical} critical requests need immediate attention",
                'count' => $critical,
            ];
        }

        $servicesByCategory = $this->context->activeServices()
            ->groupBy(fn ($s) => $s->category?->value ?? 'unknown');

        foreach ($servicesByCategory as $cat => $services) {
            if ($services->count() <= 1) {
                $patterns[] = [
                    'type' => 'underserved_category',
                    'description' => "Category '{$cat}' has only {$services->count()} active service provider(s)",
                    'category' => $cat,
                    'service_count' => $services->count(),
                ];
            }
        }

        $resolved = $this->context->resolvedRequestsCount();
        $open = $this->context->openRequests()->count();
        if ($open > $resolved && $open > 0) {
            $patterns[] = [
                'type' => 'resolution_backlog',
                'description' => "More open requests ({$open}) than resolved ({$resolved})",
                'open' => $open,
                'resolved' => $resolved,
            ];
        }

        return $patterns;
    }

    private function trendLabel(string $direction): string
    {
        return match ($direction) {
            'increasing' => 'Increasing Demand',
            'slightly_increasing' => 'Slightly Increasing',
            'stable' => 'Stable',
            'slightly_decreasing' => 'Slightly Decreasing',
            'decreasing' => 'Decreasing Demand',
            default => 'Unknown',
        };
    }
}
