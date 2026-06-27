<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;

class CommunityHealthService
{
    public function __construct(
        private ContextBuilder $context
    ) {}

    public function assess(): array
    {
        $resolutionRate = $this->resolutionRate();
        $openVsResolved = $this->openVsResolvedBalance();
        $serviceCoverage = $this->serviceCoverageScore();
        $criticalBurden = $this->criticalBurden();
        $activityLevel = $this->activityLevelScore();
        $opportunityHealth = $this->opportunityHealth();

        $scores = [
            'resolution_rate' => $resolutionRate['score'],
            'open_vs_resolved' => $openVsResolved,
            'service_coverage' => $serviceCoverage,
            'critical_burden' => $criticalBurden,
            'activity_level' => $activityLevel,
            'opportunity_health' => $opportunityHealth,
        ];

        $overall = round(array_sum($scores) / count($scores));

        $status = $this->determineStatus($overall);
        $color = $this->statusColor($status);

        return [
            'status' => $status,
            'score' => $overall,
            'color' => $color,
            'explanation' => $this->explanation($status, $scores),
            'breakdown' => [
                'resolution_rate' => $resolutionRate,
                'open_vs_resolved_score' => $openVsResolved,
                'service_coverage_score' => $serviceCoverage,
                'critical_burden_score' => $criticalBurden,
                'activity_level_score' => $activityLevel,
                'opportunity_health_score' => $opportunityHealth,
            ],
        ];
    }

    private function resolutionRate(): array
    {
        $total = Request::count();
        $resolved = Request::where('status', 'resolved')->count();
        $rate = $total > 0 ? ($resolved / $total) * 100 : 0;

        return [
            'percentage' => round($rate, 1),
            'resolved' => $resolved,
            'total' => $total,
            'score' => match (true) {
                $rate >= 70 => 100,
                $rate >= 50 => 75,
                $rate >= 30 => 50,
                $rate >= 10 => 25,
                default => 10,
            },
        ];
    }

    private function openVsResolvedBalance(): int
    {
        $open = $this->context->openRequests()->count();
        $resolved = $this->context->resolvedRequestsCount();

        if ($open === 0 && $resolved === 0) return 50;
        if ($open === 0) return 100;

        $ratio = $resolved / max($open, 1);
        return match (true) {
            $ratio >= 2 => 100,
            $ratio >= 1 => 80,
            $ratio >= 0.5 => 60,
            $ratio >= 0.25 => 40,
            $ratio > 0 => 20,
            default => 10,
        };
    }

    private function serviceCoverageScore(): int
    {
        $requests = $this->context->openRequests()->count();
        $services = $this->context->activeServices()->count();

        if ($requests === 0) return 100;
        if ($services === 0) return 0;

        $ratio = $services / $requests;
        return match (true) {
            $ratio >= 1 => 100,
            $ratio >= 0.75 => 80,
            $ratio >= 0.5 => 60,
            $ratio >= 0.25 => 40,
            default => 20,
        };
    }

    private function criticalBurden(): int
    {
        $critical = $this->context->urgentRequests()->count();
        $total = $this->context->openRequests()->count();

        if ($critical === 0) return 100;
        if ($total === 0) return 100;

        $ratio = $critical / $total;
        return match (true) {
            $ratio <= 0.1 => 90,
            $ratio <= 0.2 => 70,
            $ratio <= 0.3 => 50,
            $ratio <= 0.5 => 30,
            default => 15,
        };
    }

    private function activityLevelScore(): int
    {
        $count = $this->context->recentActivityLogs(24)->count();
        return match (true) {
            $count >= 20 => 100,
            $count >= 10 => 80,
            $count >= 5 => 60,
            $count >= 1 => 40,
            default => 20,
        };
    }

    private function opportunityHealth(): int
    {
        $count = $this->context->activeOpportunities()->count();
        return match (true) {
            $count >= 10 => 100,
            $count >= 5 => 80,
            $count >= 3 => 60,
            $count >= 1 => 40,
            default => 20,
        };
    }

    private function determineStatus(int $score): string
    {
        return match (true) {
            $score >= 80 => 'Excellent',
            $score >= 60 => 'Good',
            $score >= 40 => 'Warning',
            default => 'Critical',
        };
    }

    private function statusColor(string $status): string
    {
        return match ($status) {
            'Excellent' => 'emerald',
            'Good' => 'blue',
            'Warning' => 'amber',
            'Critical' => 'red',
            default => 'slate',
        };
    }

    private function explanation(string $status, array $scores): string
    {
        return match ($status) {
            'Excellent' => 'The community is thriving with high resolution rates, good service coverage, and strong engagement.',
            'Good' => 'Community health is positive but there are areas for improvement in service coverage or resolution efficiency.',
            'Warning' => 'Community health requires attention. Resolution rates or service coverage need improvement to prevent decline.',
            'Critical' => 'The community is under significant strain. Immediate action is needed to address critical requests and service gaps.',
            default => 'Health status is currently unavailable.',
        };
    }

    public function metrics(): array
    {
        return [
            'resolution_rate' => round(Request::where('status', 'resolved')->count() / max(Request::count(), 1) * 100, 1),
            'active_services' => Service::active()->count(),
            'open_requests' => Request::open()->count(),
            'critical_requests' => $this->context->urgentRequests()->count(),
            'active_opportunities' => $this->context->activeOpportunities()->count(),
            'upcoming_events' => $this->context->scheduledEvents()->count(),
            'recent_activity' => $this->context->recentActivityLogs(24)->count(),
        ];
    }
}
