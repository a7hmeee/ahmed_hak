<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Cache;

class DailySummaryService
{
    private const CACHE_TTL = 1800;

    public function __construct(
        private ContextBuilder $context,
        private CommunityHealthService $health,
        private CommunityInsightService $insights,
        private TrendAnalysisService $trends,
        private RecommendationService $recommendations,
        private RiskDetectionService $risks
    ) {}

    public function morning(): array
    {
        $cacheKey = 'ai_summary_morning_'.now()->format('Ymd');
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            return $this->buildSummary('morning');
        });
    }

    public function evening(): array
    {
        $cacheKey = 'ai_summary_evening_'.now()->format('Ymd');
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            return $this->buildSummary('evening');
        });
    }

    public function weekly(): array
    {
        $cacheKey = 'ai_summary_weekly_'.now()->format('YW');
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $start = now()->startOfWeek();
            $end = now();

            $activityCount = ActivityLog::whereBetween('created_at', [$start, $end])->count();
            $newRequests = Request::whereBetween('created_at', [$start, $end])->count();
            $resolvedCount = Request::whereBetween('updated_at', [$start, $end])
                ->where('status', 'resolved')->count();

            return [
                'period' => 'weekly',
                'week' => $start->format('M d').' - '.$end->format('M d, Y'),
                'total_activities' => $activityCount,
                'new_requests' => $newRequests,
                'resolved_requests' => $resolvedCount,
                'avg_daily_requests' => $end->diffInDays($start) > 0
                    ? round($newRequests / $end->diffInDays($start), 1) : $newRequests,
                'summary_ar' => $this->arabicWeeklySummary($newRequests, $resolvedCount, $activityCount),
                ...$this->sharedData(),
            ];
        });
    }

    public function monthly(): array
    {
        $cacheKey = 'ai_summary_monthly_'.now()->format('Ym');
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $start = now()->startOfMonth();
            $end = now();

            $activityCount = ActivityLog::whereBetween('created_at', [$start, $end])->count();
            $newRequests = Request::whereBetween('created_at', [$start, $end])->count();
            $resolvedCount = Request::whereBetween('updated_at', [$start, $end])
                ->where('status', 'resolved')->count();
            $newServices = Service::whereBetween('created_at', [$start, $end])->count();

            return [
                'period' => 'monthly',
                'month' => $start->format('F Y'),
                'total_activities' => $activityCount,
                'new_requests' => $newRequests,
                'resolved_requests' => $resolvedCount,
                'new_services' => $newServices,
                'summary_ar' => $this->arabicMonthlySummary($newRequests, $resolvedCount, $newServices, $activityCount),
                ...$this->sharedData(),
            ];
        });
    }

    public function refresh(): void
    {
        $prefix = 'ai_summary_';
        foreach (['morning', 'evening', 'weekly', 'monthly'] as $type) {
            $key = $prefix.$type.'_'.now()->format($type === 'monthly' ? 'Ym' : ($type === 'weekly' ? 'YW' : 'Ymd'));
            Cache::forget($key);
        }
    }

    private function buildSummary(string $timeOfDay): array
    {
        $today = now()->startOfDay();
        $now = now();

        $todayRequests = Request::where('created_at', '>=', $today)->count();
        $todayResolved = Request::where('updated_at', '>=', $today)
            ->where('status', 'resolved')->count();
        $todayActivities = ActivityLog::where('created_at', '>=', $today)->count();
        $health = $this->health->assess();
        $riskData = $this->risks->detect();
        $recData = $this->recommendations->generate();

        return [
            'period' => 'daily',
            'time_of_day' => $timeOfDay,
            'date' => $today->format('l, F j, Y'),
            'today_requests' => $todayRequests,
            'today_resolved' => $todayResolved,
            'today_activities' => $todayActivities,
            'open_requests' => $this->context->openRequests()->count(),
            'active_services' => $this->context->activeServices()->count(),
            'active_opportunities' => $this->context->activeOpportunities()->count(),
            'upcoming_events' => $this->context->scheduledEvents()->count(),
            'report_time' => $now->format('g:i A'),
            'summary_ar' => $this->arabicDailySummary($timeOfDay, $todayRequests, $todayResolved, $todayActivities, $health),
            ...$this->sharedData(),
        ];
    }

    private function sharedData(): array
    {
        $health = $this->health->assess();
        $riskData = $this->risks->detect();
        $recData = $this->recommendations->generate();

        return [
            'health_status' => $health['status'],
            'health_score' => $health['score'],
            'health_color' => $health['color'],
            'risk_count' => $riskData['count'],
            'top_risk' => $riskData['highest_risk']['title'] ?? null,
            'top_recommendation' => $recData['top']['title'] ?? null,
            'most_requested_category' => $this->insights->mostRequestedCategory(),
            'fastest_growing' => $this->insights->fastestGrowingCategory(),
        ];
    }

    private function arabicDailySummary(string $timeOfDay, int $requests, int $resolved, int $activities, array $health): string
    {
        $greeting = $timeOfDay === 'morning' ? 'صباح الخير' : 'مساء الخير';
        $statusAr = match ($health['status']) {
            'Excellent' => 'ممتازة',
            'Good' => 'جيدة',
            'Warning' => 'تحتاج للاهتمام',
            'Critical' => 'حرجة',
            default => $health['status'],
        };

        return "{$greeting}، إليك ملخص المجتمع لهذا اليوم. تم تسجيل {$requests} طلب جديد، وتم حل {$resolved} طلب، مع {$activities} نشاط. صحة المجتمع: {$statusAr}.";
    }

    private function arabicWeeklySummary(int $requests, int $resolved, int $activities): string
    {
        return "ملخص الأسبوع: {$requests} طلب جديد، {$resolved} طلب تم حلها، {$activities} نشاط. "
            .($requests > $resolved ? 'هناك حاجة لزيادة سرعة الاستجابة للطلبات.' : 'أداء جيد في حل الطلبات هذا الأسبوع.');
    }

    private function arabicMonthlySummary(int $requests, int $resolved, int $services, int $activities): string
    {
        return "التقرير الشهري: {$requests} طلب، {$resolved} تم الحل، {$services} خدمة جديدة، {$activities} نشاط. "
            .($services > 0 ? 'تم إضافة خدمات جديدة مما يعزز قدرة المجتمع.' : 'يشجع على إضافة المزيد من الخدمات.');
    }
}
