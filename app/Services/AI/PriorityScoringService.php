<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Enums\UrgencyLevel;

class PriorityScoringService
{
    private const MAX_SCORE = 100;
    private const URGENCY_WEIGHT = 35;
    private const WAITING_WEIGHT = 25;
    private const SERVICE_GAP_WEIGHT = 15;
    private const CATEGORY_OVERLOAD_WEIGHT = 15;
    private const REPEATED_ISSUE_WEIGHT = 10;

    public function __construct(
        private ContextBuilder $context
    ) {}

    public function score(Request $request): array
    {
        $urgencyScore = $this->scoreUrgency($request->urgency_level);
        $waitingScore = $this->scoreWaitingTime($request);
        $serviceGapScore = $this->scoreServiceGap($request);
        $categoryOverloadScore = $this->scoreCategoryOverload($request);
        $repeatedIssueScore = $this->scoreRepeatedIssues($request);

        $total = $urgencyScore + $waitingScore + $serviceGapScore + $categoryOverloadScore + $repeatedIssueScore;
        $total = min($total, self::MAX_SCORE);

        return [
            'score' => $total,
            'max' => self::MAX_SCORE,
            'label' => $this->label($total),
            'breakdown' => [
                'urgency' => $urgencyScore,
                'waiting_time' => $waitingScore,
                'service_gap' => $serviceGapScore,
                'category_overload' => $categoryOverloadScore,
                'repeated_issues' => $repeatedIssueScore,
            ],
            'factors' => $this->factors($request, $total),
        ];
    }

    public function scoreAll(): array
    {
        $requests = $this->context->openRequests();
        $scored = $requests->map(fn ($r) => array_merge(
            ['id' => $r->id, 'title' => $r->title, 'category' => $r->category?->value ?? 'unknown'],
            $this->score($r)
        ));

        return $scored->sortByDesc('score')->values()->toArray();
    }

    public function highestPriority(): ?array
    {
        $scored = $this->scoreAll();
        return $scored[0] ?? null;
    }

    private function scoreUrgency(UrgencyLevel $urgency): int
    {
        return match ($urgency->value) {
            'critical' => 35,
            'high' => 25,
            'medium' => 15,
            'low' => 5,
            default => 0,
        };
    }

    private function scoreWaitingTime(Request $request): int
    {
        $hours = $request->created_at->diffInHours(now());
        if ($hours <= 1) return 0;
        if ($hours <= 6) return 5;
        if ($hours <= 24) return 10;
        if ($hours <= 72) return 15;
        if ($hours <= 168) return 20;
        return self::WAITING_WEIGHT;
    }

    private function scoreServiceGap(Request $request): int
    {
        $catValue = $request->category?->value ?? 'unknown';
        $servicesInCategory = $this->context->activeServices()
            ->filter(fn ($s) => ($s->category?->value ?? 'unknown') === $catValue)
            ->count();

        if ($servicesInCategory === 0) return self::SERVICE_GAP_WEIGHT;
        if ($servicesInCategory <= 2) return 10;
        if ($servicesInCategory <= 5) return 5;
        return 0;
    }

    private function scoreCategoryOverload(Request $request): int
    {
        $catValue = $request->category?->value ?? 'unknown';
        $requestsInCategory = $this->context->openRequests()
            ->filter(fn ($r) => ($r->category?->value ?? 'unknown') === $catValue)
            ->count();

        if ($requestsInCategory >= 10) return self::CATEGORY_OVERLOAD_WEIGHT;
        if ($requestsInCategory >= 6) return 10;
        if ($requestsInCategory >= 3) return 5;
        return 0;
    }

    private function scoreRepeatedIssues(Request $request): int
    {
        $catValue = $request->category?->value ?? 'unknown';
        $resolved = Request::where('category', $catValue)
            ->where('status', 'resolved')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        if ($resolved >= 10) return 5;
        if ($resolved >= 5) return 2;

        $openInCategory = $this->context->openRequests()
            ->filter(fn ($r) => ($r->category?->value ?? 'unknown') === $catValue)
            ->count();

        if ($openInCategory >= 8) return self::REPEATED_ISSUE_WEIGHT;
        if ($openInCategory >= 4) return 5;
        return 0;
    }

    private function label(int $score): string
    {
        return match (true) {
            $score >= 80 => 'Critical Priority',
            $score >= 60 => 'High Priority',
            $score >= 40 => 'Medium Priority',
            $score >= 20 => 'Low Priority',
            default => 'Routine',
        };
    }

    private function factors(Request $request, int $totalScore): array
    {
        $factors = [];

        if ($request->urgency_level?->value === 'critical') {
            $factors[] = 'Urgency is critical';
        }

        $hours = $request->created_at->diffInHours(now());
        if ($hours > 48) {
            $factors[] = 'Waiting for '.round($hours / 24).' days';
        }

        $catValue = $request->category?->value ?? 'unknown';
        $servicesInCategory = $this->context->activeServices()
            ->filter(fn ($s) => ($s->category?->value ?? 'unknown') === $catValue)
            ->count();
        if ($servicesInCategory === 0) {
            $factors[] = 'No providers available in this category';
        }

        return $factors;
    }
}
