<?php

namespace App\Services\AI;

class DecisionEngine
{
    public function __construct(
        private CommunityHealthService $health,
        private RiskDetectionService $risks,
        private RecommendationService $recommendations,
        private CommunityInsightService $insights,
        private TrendAnalysisService $trends,
        private PriorityScoringService $priorities,
        private RuleEngine $rules
    ) {}

    public function decide(): array
    {
        $health = $this->health->assess();
        $riskData = $this->risks->detect();
        $recommendationData = $this->recommendations->generate();
        $insightData = $this->insights->all();
        $trendData = $this->trends->analyze();
        $highestPriority = $this->priorities->highestPriority();

        $ctx = app(ContextBuilder::class);
        $ruleContext = [
            'open_requests' => $ctx->openRequests()->count(),
            'critical_requests' => $ctx->urgentRequests()->count(),
            'resolution_rate' => $health['breakdown']['resolution_rate']['percentage'] ?? 0,
            'service_count' => $ctx->activeServices()->count(),
            'request_count' => $ctx->openRequests()->count(),
            'recent_activity' => $ctx->recentActivityLogs(24)->count(),
            'upcoming_events' => $ctx->scheduledEvents()->count(),
            'active_opportunities' => $ctx->activeOpportunities()->count(),
            'overloaded_categories' => $this->getOverloadedCategories($riskData),
        ];

        $triggeredRules = $this->rules->evaluate($ruleContext);

        $highestConcern = $this->determineHighestConcern($health, $riskData, $trendData);
        $confidence = $this->calculateConfidence($health, $riskData);

        $topRec = $recommendationData['top'] ?? null;
        $topRisk = $riskData['highest_risk'] ?? null;

        return [
            'community_status' => $health['status'],
            'health_score' => $health['score'],
            'health_color' => $health['color'],
            'highest_concern' => $highestConcern,
            'top_recommendation' => $topRec ? [
                'title' => $topRec['title'],
                'description' => $topRec['description'],
                'priority' => $topRec['priority'],
            ] : null,
            'top_risk' => $topRisk ? [
                'title' => $topRisk['title'],
                'description' => $topRisk['description'],
                'severity' => $topRisk['severity'],
            ] : null,
            'most_requested_category' => $insightData['most_requested_category'],
            'fastest_growing' => $insightData['fastest_growing_category'],
            'demand_trend' => $trendData['demand_trends']['label'] ?? 'Unknown',
            'triggered_rules' => count($triggeredRules),
            'risk_count' => $riskData['count'],
            'critical_risk_count' => $riskData['critical_count'],
            'recommendation_count' => $recommendationData['count'],
            'highest_priority_request' => $highestPriority ? [
                'title' => $highestPriority['title'],
                'score' => $highestPriority['score'],
                'label' => $highestPriority['label'],
            ] : null,
            'confidence' => $confidence,
            'generated_at' => now()->toIso8601String(),
        ];
    }

    private function determineHighestConcern(array $health, array $riskData, array $trendData): array
    {
        if ($health['score'] < 40) {
            return ['area' => 'Community Health', 'reason' => 'Overall health score is critical'];
        }

        if (!empty($riskData['risks'])) {
            $top = $riskData['risks'][0];
            return ['area' => $top['title'], 'reason' => $top['description']];
        }

        $trend = $trendData['demand_trends'] ?? [];
        if (($trend['direction'] ?? '') === 'increasing') {
            return ['area' => 'Rising Demand', 'reason' => 'Request volume is increasing significantly'];
        }

        return ['area' => 'Routine Monitoring', 'reason' => 'No critical concerns detected'];
    }

    private function calculateConfidence(array $health, array $riskData): int
    {
        $score = 80;

        if ($health['score'] >= 80) $score += 10;
        elseif ($health['score'] <= 30) $score -= 15;

        if (empty($riskData['risks'])) $score += 5;
        elseif ($riskData['critical_count'] > 2) $score -= 10;

        if ($health['breakdown']['resolution_rate']['total'] > 50) $score += 5;

        return max(min($score, 99), 50);
    }

    private function getOverloadedCategories(array $riskData): array
    {
        $overloaded = [];
        foreach ($riskData['risks'] ?? [] as $risk) {
            if ($risk['type'] === 'category_overload') {
                $overloaded[] = $risk['category'] ?? 'unknown';
            }
        }
        return $overloaded;
    }

    private function countCritical(): int
    {
        return app(ContextBuilder::class)->urgentRequests()->count();
    }
}
