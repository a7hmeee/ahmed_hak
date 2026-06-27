<?php

namespace App\Services\AI;

class AIManager
{
    public function __construct(
        public readonly ContextBuilder $context,
        public readonly StatisticsService $statistics,
        public readonly QueryInterpreterService $interpreter,
        public readonly PriorityScoringService $priorities,
        public readonly RuleEngine $rules,
        public readonly SmartSearchService $search,
        public readonly CommunityInsightService $insights,
        public readonly TrendAnalysisService $trends,
        public readonly RiskDetectionService $risks,
        public readonly RecommendationService $recommendations,
        public readonly CommunityHealthService $health,
        public readonly DecisionEngine $decisions,
        public readonly DailySummaryService $summaries,
        public readonly ChatEngineService $chat,
        public readonly AlertService $alerts,
        public readonly PageAssistantService $pageAssistant,
        public readonly ExplanationService $explanations,
        public readonly TimelineService $timeline,
    ) {}

    public function fullReport(): array
    {
        return [
            'health' => $this->health->assess(),
            'risks' => $this->risks->detect(),
            'recommendations' => $this->recommendations->generate(),
            'insights' => $this->insights->all(),
            'trends' => $this->trends->analyze(),
            'decision' => $this->decisions->decide(),
            'statistics' => [
                'resolution_rate' => $this->statistics->resolutionRate(),
                'urgency_percentages' => $this->statistics->urgencyPercentages(),
                'weekly_trend' => $this->statistics->weeklyTrend(),
            ],
            'generated_at' => now()->toIso8601String(),
        ];
    }

    public function dashboardCards(): array
    {
        $decision = $this->decisions->decide();
        $health = $decision['community_status'];
        $risks = $this->risks->detect();
        $mostRequested = $this->insights->mostRequestedCategory();
        $fastestGrowing = $this->insights->fastestGrowingCategory();
        $topRec = $decision['top_recommendation'];
        $topProviders = $this->insights->topProviders(1);

        return [
            'community_health' => [
                'status' => $health,
                'score' => $decision['health_score'],
                'color' => $decision['health_color'],
            ],
            'highest_risk' => $risks['highest_risk'] ?? null,
            'most_needed_service' => $mostRequested,
            'fastest_growing_category' => $fastestGrowing,
            'ai_recommendation' => $topRec,
            'community_status' => [
                'concern' => $decision['highest_concern'],
                'confidence' => $decision['confidence'],
            ],
            'top_provider' => $topProviders[0] ?? null,
            'priority_request' => $decision['highest_priority_request'],
        ];
    }

    public function chat(string $question): array
    {
        return $this->chat->answer($question);
    }

    public function alerts(): array
    {
        return $this->alerts->detect();
    }

    public function commands(): array
    {
        return [
            ['id' => 'health', 'label' => 'حالة المجتمع', 'description' => 'عرض تقييم صحة المجتمع', 'icon' => 'heart', 'route' => null],
            ['id' => 'urgent', 'label' => 'الطلبات العاجلة', 'description' => 'عرض الطلبات الحرجة', 'icon' => 'exclamation', 'route' => 'requests'],
            ['id' => 'services', 'label' => 'الخدمات', 'description' => 'عرض جميع الخدمات', 'icon' => 'wrench', 'route' => 'services'],
            ['id' => 'requests', 'label' => 'الطلبات', 'description' => 'عرض جميع الطلبات', 'icon' => 'document', 'route' => 'requests'],
            ['id' => 'opportunities', 'label' => 'الفرص', 'description' => 'عرض الفرص المتاحة', 'icon' => 'lightning', 'route' => 'opportunities'],
            ['id' => 'events', 'label' => 'الفعاليات', 'description' => 'عرض الفعاليات', 'icon' => 'calendar', 'route' => 'events'],
            ['id' => 'map', 'label' => 'خريطة المجتمع', 'description' => 'عرض الخريطة التفاعلية', 'icon' => 'map', 'route' => 'community-map'],
            ['id' => 'analytics', 'label' => 'الإحصائيات', 'description' => 'عرض الإحصائيات', 'icon' => 'chart', 'route' => 'analytics'],
            ['id' => 'intelligence', 'label' => 'ذكاء المجتمع', 'description' => 'عرض تحليل الذكاء', 'icon' => 'brain', 'route' => 'intelligence'],
            ['id' => 'risks', 'label' => 'المخاطر', 'description' => 'عرض المخاطر المكتشفة', 'icon' => 'shield', 'route' => null],
            ['id' => 'recommendations', 'label' => 'التوصيات', 'description' => 'عرض التوصيات', 'icon' => 'lightbulb', 'route' => null],
            ['id' => 'briefing', 'label' => 'الملخص اليومي', 'description' => 'عرض الملخص اليومي', 'icon' => 'document-text', 'route' => null],
            ['id' => 'timeline', 'label' => 'الجدول الزمني', 'description' => 'عرض الجدول الزمني', 'icon' => 'clock', 'route' => null],
            ['id' => 'search', 'label' => 'بحث ذكي', 'description' => 'بحث باللغة الطبيعية', 'icon' => 'magnifying-glass', 'route' => null],
        ];
    }

    public function executeCommand(string $commandId): array
    {
        return match($commandId) {
            'health' => $this->health->assess(),
            'urgent' => ['data' => $this->context->urgentRequests()->toArray()],
            'risks' => $this->risks->detect(),
            'recommendations' => $this->recommendations->generate(),
            'briefing' => $this->summaries->morning(),
            'timeline' => $this->timeline->today(),
            default => ['message' => 'تم تنفيذ الأمر: ' . $commandId],
        };
    }

    public function refreshCache(): void
    {
        $this->context->invalidate();
    }
}
