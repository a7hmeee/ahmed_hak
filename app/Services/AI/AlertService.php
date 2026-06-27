<?php

namespace App\Services\AI;

use App\Enums\UrgencyLevel;
use App\Enums\RequestStatus;
use App\Enums\ServiceStatus;
use App\Enums\OpportunityStatus;
use App\Models\Request;
use App\Models\Service;
use App\Models\Opportunity;
use App\Models\User;

class AlertService
{
    public function __construct(
        private readonly ContextBuilder $context,
        private readonly StatisticsService $statistics,
        private readonly CommunityHealthService $health,
    ) {}

    public function detect(): array
    {
        $alerts = array_merge(
            $this->criticalRequests(),
            $this->inactiveProviders(),
            $this->serviceShortages(),
            $this->expiredOpportunities(),
            $this->lowParticipation(),
            $this->agingRequests(),
            $this->lowResolutionRate(),
        );

        usort($alerts, fn ($a, $b) => $b['severity'] <=> $a['severity']);

        return [
            'alerts' => $alerts,
            'count' => count($alerts),
            'critical_count' => count(array_filter($alerts, fn ($a) => $a['severity'] >= 80)),
            'warning_count' => count(array_filter($alerts, fn ($a) => $a['severity'] >= 50 && $a['severity'] < 80)),
            'info_count' => count(array_filter($alerts, fn ($a) => $a['severity'] < 50)),
        ];
    }

    private function criticalRequests(): array
    {
        $critical = $this->context->urgentRequests()->count();
        if ($critical === 0) return [];

        return [[
            'type' => 'critical_requests',
            'title' => "{$critical} طلب عاجل يحتاج تدخل فوري",
            'description' => "يوجد {$critical} طلب بمستوى إلحاح 'حرج' لم يتم معالجته بعد.",
            'severity' => 90,
            'icon' => 'exclamation-triangle',
            'color' => 'red',
            'action' => 'عرض الطلبات العاجلة',
            'action_url' => route('requests'),
        ]];
    }

    private function inactiveProviders(): array
    {
        $totalProviders = User::where('role', 'provider')->count();
        $activeProviders = $this->context->allProviders()
            ->filter(fn ($p) => ($p->services_count ?? 0) > 0)
            ->count();

        $inactive = $totalProviders - $activeProviders;
        if ($inactive <= 0) return [];

        return [[
            'type' => 'inactive_providers',
            'title' => "{$inactive} مزود خدمة غير نشط",
            'description' => "يوجد {$inactive} مزود خدمة مسجل بدون أي خدمات نشطة.",
            'severity' => 70,
            'icon' => 'user-minus',
            'color' => 'amber',
            'action' => 'عرض مزودي الخدمات',
            'action_url' => route('services'),
        ]];
    }

    private function serviceShortages(): array
    {
        $reqCats = $this->context->requestCountByCategory();
        $svcCats = $this->context->serviceCountByCategory();
        $shortages = [];

        foreach ($reqCats as $cat => $count) {
            $svcCount = $svcCats[$cat] ?? 0;
            if ($svcCount === 0 && $count >= 2) {
                $label = \App\Enums\Category::tryFrom($cat)?->label() ?? $cat;
                $shortages[] = [
                    'type' => 'service_shortage',
                    'title' => "لا توجد خدمات في فئة {$label}",
                    'description' => "يوجد {$count} طلب مفتوح في فئة {$label} بدون أي خدمات متاحة.",
                    'severity' => 85,
                    'icon' => 'no-symbol',
                    'color' => 'red',
                    'category' => $cat,
                    'action' => "عرض طلبات {$label}",
                ];
            }
        }

        return $shortages;
    }

    private function expiredOpportunities(): array
    {
        $expired = Opportunity::where('status', OpportunityStatus::Active)
            ->where('expiry_date', '<', now())
            ->count();

        if ($expired === 0) return [];

        return [[
            'type' => 'expired_opportunities',
            'title' => "{$expired} فرصة منتهية الصلاحية",
            'description' => "يوجد {$expired} فرصة نشطة منتهية الصلاحية تحتاج إلى تحديث.",
            'severity' => 60,
            'icon' => 'clock',
            'color' => 'amber',
            'action' => 'عرض الفرص',
            'action_url' => route('opportunities'),
        ]];
    }

    private function lowParticipation(): array
    {
        $recent = $this->context->recentActivityLogs(168);
        $count = $recent->count();

        if ($count >= 10) return [];

        return [[
            'type' => 'low_participation',
            'title' => 'نشاط منخفض هذا الأسبوع',
            'description' => "تم تسجيل {$count} نشاطة فقط في آخر 7 أيام.",
            'severity' => 55,
            'icon' => 'arrow-trending-down',
            'color' => 'amber',
            'action' => 'عرض النشاطات',
        ]];
    }

    private function agingRequests(): array
    {
        $aging = $this->context->requestsOlderThanHours(72)->count();
        if ($aging === 0) return [];

        return [[
            'type' => 'aging_requests',
            'title' => "{$aging} طلب مفتوح منذ أكثر من 72 ساعة",
            'description' => "هذه الطلبات لم يتم معالجتها وقد تؤثر على ثقة المجتمع.",
            'severity' => 65,
            'icon' => 'calendar',
            'color' => 'amber',
            'action' => 'عرض الطلبات القديمة',
            'action_url' => route('requests'),
        ]];
    }

    private function lowResolutionRate(): array
    {
        $rate = $this->statistics->resolutionRate();
        if ($rate['rate'] >= 50 || $rate['total'] < 5) return [];

        return [[
            'type' => 'low_resolution_rate',
            'title' => 'معدل حل منخفض: ' . round($rate['rate'], 1) . '%',
            'description' => "تم حل {$rate['resolved']} من أصل {$rate['total']} طلب فقط.",
            'severity' => 75,
            'icon' => 'chart-bar',
            'color' => 'red',
            'action' => 'عرض الإحصائيات',
            'action_url' => route('analytics'),
        ]];
    }
}
