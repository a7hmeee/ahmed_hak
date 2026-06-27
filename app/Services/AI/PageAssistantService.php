<?php

namespace App\Services\AI;

use App\Models\Service;
use App\Models\Request;
use App\Models\Opportunity;
use App\Models\Event;

class PageAssistantService
{
    public function __construct(
        private readonly ContextBuilder $context,
        private readonly StatisticsService $statistics,
        private readonly CommunityInsightService $insights,
        private readonly TrendAnalysisService $trends,
        private readonly PriorityScoringService $priorities,
        private readonly RecommendationService $recommendations,
    ) {}

    public function forService(Service $service): array
    {
        $sameCategory = $this->context->activeServices()
            ->filter(fn ($s) => ($s->category?->value ?? '') === ($service->category?->value ?? '') && $s->id !== $service->id)
            ->take(3)
            ->map(fn ($s) => ['id' => $s->id, 'title' => $s->title, 'category' => $s->category?->label() ?? ''])
            ->toArray();

        $demand = $this->context->openRequests()
            ->filter(fn ($r) => ($r->category?->value ?? '') === ($service->category?->value ?? ''))
            ->count();

        $improvements = [];
        if ($demand > 5) {
            $improvements[] = "الطلب على هذه الفئة مرتفع ({$demand} طلب مفتوح). يُنصح بتوسيع نطاق الخدمة.";
        }
        if ($service->contact_phone === null) {
            $improvements[] = "لم يتم إدخال رقم هاتف للتواصل. يُنصح بإضافة معلومات الاتصال.";
        }

        $summary = "هذه خدمة '{$service->title}' في فئة " . ($service->category?->label() ?? 'غير محدد') . ". ";
        $summary .= "حالتها: " . ($service->availability_status?->label() ?? 'غير معروفة') . ". ";
        $summary .= "الطلب في هذه الفئة: {$demand} طلب مفتوح.";

        return [
            'summary' => $summary,
            'same_category' => $sameCategory,
            'demand_count' => $demand,
            'improvements' => $improvements,
            'suggestions' => array_merge(
                $demand > 0 ? ["يوجد {$demand} طلب في هذه الفئة يمكن مساعدتهم"] : [],
                empty($improvements) ? [] : ['تحسين الخدمة'],
            ),
        ];
    }

    public function forRequest(Request $request): array
    {
        $score = $this->priorities->score($request);

        $providers = $this->context->activeServices()
            ->filter(fn ($s) => ($s->category?->value ?? '') === ($request->category?->value ?? ''))
            ->take(3)
            ->map(fn ($s) => ['id' => $s->id, 'title' => $s->title, 'provider' => $s->user?->name ?? 'غير معروف'])
            ->toArray();

        $actions = [];
        if ($request->urgency_level === \App\Enums\UrgencyLevel::Critical) {
            $actions[] = 'هذا طلب عاجل - يُنصح بالمعالجة الفورية';
        }
        if (empty($providers)) {
            $actions[] = 'لا توجد خدمات متاحة في هذه الفئة - يُنصح بإضافة مزود خدمة';
        }
        $actions[] = 'يمكنك تحديث حالة الطلب إلى "قيد المعالجة"';

        $summary = "طلب '{$request->title}' بمستوى إلحاح " . ($request->urgency_level?->label() ?? 'غير محدد') . ". ";
        $summary .= "الأولوية: {$score['label']} ({$score['score']}/100). ";
        $summary .= "الفئة: " . ($request->category?->label() ?? 'غير محدد') . ". ";

        return [
            'summary' => $summary,
            'priority_score' => $score,
            'matching_providers' => $providers,
            'recommended_actions' => $actions,
            'suggestions' => [
                'عرض الطلبات المشابهة',
                'تقييم الأولوية',
                'اقتراح مزودين',
            ],
        ];
    }

    public function forOpportunity(Opportunity $opportunity): array
    {
        $daysLeft = null;
        if ($opportunity->expiry_date) {
            $daysLeft = max(0, now()->diffInDays($opportunity->expiry_date, false));
        }

        $similar = $this->context->activeOpportunities()
            ->filter(fn ($o) => ($o->type?->value ?? '') === ($opportunity->type?->value ?? '') && $o->id !== $opportunity->id)
            ->take(3)
            ->map(fn ($o) => ['id' => $o->id, 'title' => $o->title, 'type' => $o->type?->label() ?? ''])
            ->toArray();

        $summary = "فرصة '{$opportunity->title}' من نوع " . ($opportunity->type?->label() ?? 'غير محدد') . ". ";
        $summary .= "الحالة: " . ($opportunity->status?->label() ?? 'غير معروفة') . ". ";
        if ($daysLeft !== null) {
            $summary .= "متبقي {$daysLeft} يوم.";
        } else {
            $summary .= "بلا تاريخ انتهاء.";
        }

        return [
            'summary' => $summary,
            'days_left' => $daysLeft,
            'similar_opportunities' => $similar,
            'suggestions' => array_merge(
                $daysLeft !== null && $daysLeft <= 3 ? ['الفرصة تنتهي قريباً - يُنصح بالترويج'] : [],
                ['عرض الفرص المشابهة', 'مشاركة الفرصة'],
            ),
        ];
    }

    public function forEvent(Event $event): array
    {
        $daysUntil = $event->event_date ? now()->diffInDays($event->event_date, false) : null;
        $isPast = $event->event_date?->isPast() ?? false;

        $upcoming = $this->context->scheduledEvents()
            ->filter(fn ($e) => $e->id !== $event->id)
            ->take(3)
            ->map(fn ($e) => ['id' => $e->id, 'title' => $e->title, 'date' => $e->event_date?->format('Y-m-d') ?? ''])
            ->toArray();

        $totalEvents = Event::count();
        $scheduledCount = Event::where('status', 'scheduled')->count();

        $popularity = 'متوسطة';
        if ($event->max_attendees && $event->max_attendees > 50) {
            $popularity = 'عالية';
        } elseif ($event->max_attendees && $event->max_attendees < 20) {
            $popularity = 'منخفضة';
        }

        $summary = "فعالية '{$event->title}'. ";
        if ($event->event_date) {
            if ($isPast) {
                $summary .= "أقيمت في {$event->event_date->format('Y-m-d')}.";
            } else {
                $summary .= "ستُقام بعد {$daysUntil} يوم.";
            }
        } else {
            $summary .= "تاريخ غير محدد.";
        }
        $summary .= " التوقعات: {$popularity}.";

        $suggestions = [];
        if ($daysUntil !== null && !$isPast && $daysUntil <= 7) {
            $suggestions[] = 'الفعالية خلال أسبوع - يُنصح بالترويج';
        }
        if ($event->max_attendees === null) {
            $suggestions[] = 'لم يتم تحديد السعة القصوى - يُنصح بإضافتها';
        }
        $suggestions[] = 'عرض الفعاليات المشابهة';

        return [
            'summary' => $summary,
            'days_until' => $daysUntil,
            'is_past' => $isPast,
            'estimated_popularity' => $popularity,
            'similar_events' => $upcoming,
            'suggestions' => $suggestions,
        ];
    }
}
