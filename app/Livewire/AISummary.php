<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class AISummary extends Component
{
    public string $page = 'dashboard';
    public array $summary = [];
    public bool $hasData = false;
    public bool $loading = true;
    public bool $expanded = false;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(string $page = 'dashboard'): void
    {
        $this->page = $page;
        $this->loadSummary();
    }

    public function loadSummary(): void
    {
        $this->loading = true;

        try {
            $this->summary = match($this->page) {
                'dashboard' => $this->buildDashboardSummary(),
                'services' => $this->buildServicesSummary(),
                'requests' => $this->buildRequestsSummary(),
                'opportunities' => $this->buildOpportunitiesSummary(),
                'events' => $this->buildEventsSummary(),
                'map' => $this->buildMapSummary(),
                'analytics' => $this->buildAnalyticsSummary(),
                'intelligence' => $this->buildIntelligenceSummary(),
                default => $this->buildDashboardSummary(),
            };
            $this->hasData = true;
        } catch (\Throwable $e) {
            report($e);
            Log::error('AI Summary: load failed', [
                'page' => $this->page,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->hasData = false;
        }

        $this->loading = false;
    }

    public function toggle(): void
    {
        $this->expanded = !$this->expanded;
    }

    private function buildDashboardSummary(): array
    {
        $health = $this->ai->health->assess();
        $counts = $this->ai->context->totalEntityCounts();

        return [
            'title' => 'ملخص لوحة التحكم',
            'text' => "المجتمع في حالة {$health['status']} ({$health['score']}/100). {$counts['open_requests']} طلب مفتوح، {$counts['active_services']} خدمة نشطة، {$counts['active_opportunities']} فرصة متاحة.",
            'score' => $health['score'],
            'color' => $health['color'],
        ];
    }

    private function buildServicesSummary(): array
    {
        $counts = $this->ai->context->totalEntityCounts();
        $cats = $this->ai->context->serviceCountByCategory();
        $topCat = !empty($cats) ? array_key_first($cats) : null;

        return [
            'title' => 'ملخص الخدمات',
            'text' => "يوجد {$counts['active_services']} خدمة نشطة. الفئة الأكثر تمثيلاً: {$topCat}.",
            'score' => min(100, $counts['active_services'] * 10),
            'color' => $counts['active_services'] > 5 ? 'emerald' : 'amber',
        ];
    }

    private function buildRequestsSummary(): array
    {
        $open = $this->ai->context->openRequests()->count();
        $urgent = $this->ai->context->urgentRequests()->count();
        $resolved = $this->ai->context->resolvedRequestsCount();

        return [
            'title' => 'ملخص الطلبات',
            'text' => "{$open} طلب مفتوح، {$urgent} عاجل، {$resolved} محلول. " . ($urgent > 0 ? "يحتاج {$urgent} طلب تدخل فوري." : "الوضع مستقر."),
            'score' => max(0, 100 - ($urgent * 20)),
            'color' => $urgent > 3 ? 'red' : ($urgent > 0 ? 'amber' : 'emerald'),
        ];
    }

    private function buildOpportunitiesSummary(): array
    {
        $active = $this->ai->context->activeOpportunities()->count();

        return [
            'title' => 'ملخص الفرص',
            'text' => "{$active} فرصة نشطة متاحة حالياً.",
            'score' => min(100, $active * 15),
            'color' => $active > 3 ? 'emerald' : 'amber',
        ];
    }

    private function buildEventsSummary(): array
    {
        $events = $this->ai->context->scheduledEvents()->count();

        return [
            'title' => 'ملخص الفعاليات',
            'text' => "{$events} فعالية قادمة مجدولة.",
            'score' => min(100, $events * 20),
            'color' => $events > 2 ? 'emerald' : 'amber',
        ];
    }

    private function buildMapSummary(): array
    {
        $counts = $this->ai->context->totalEntityCounts();
        $total = $counts['active_services'] + $counts['open_requests'] + $counts['active_opportunities'];

        return [
            'title' => 'ملخص الخريطة',
            'text' => "إجمالي النقاط على الخريطة: {$total} نقطة.",
            'score' => min(100, $total * 5),
            'color' => $total > 20 ? 'emerald' : 'blue',
        ];
    }

    private function buildAnalyticsSummary(): array
    {
        $rate = $this->ai->statistics->resolutionRate();

        return [
            'title' => 'ملخص الإحصائيات',
            'text' => "معدل الحل: {$rate['rate']}%. إجمالي الطلبات: {$rate['total']}.",
            'score' => (int) $rate['rate'],
            'color' => $rate['rate'] > 60 ? 'emerald' : ($rate['rate'] > 30 ? 'amber' : 'red'),
        ];
    }

    private function buildIntelligenceSummary(): array
    {
        $decision = $this->ai->decisions->decide();

        return [
            'title' => 'ملخص الذكاء',
            'text' => "القرار: {$decision['community_status']}. الثقة: {$decision['confidence']}%.",
            'score' => $decision['confidence'],
            'color' => $decision['health_color'],
        ];
    }

    public function render()
    {
        return view('livewire.ai-summary');
    }
}
