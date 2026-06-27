<?php

namespace App\Services\AI;

use App\Models\Request;
use App\Models\Service;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\ActivityLog;
use App\Enums\ActivityType;

class TimelineService
{
    public function __construct(
        private readonly ContextBuilder $context,
    ) {}

    public function today(): array
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();

        return $this->buildTimeline($start, $end, 'اليوم');
    }

    public function thisWeek(): array
    {
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();

        return $this->buildTimeline($start, $end, 'هذا الأسبوع');
    }

    public function thisMonth(): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        return $this->buildTimeline($start, $end, 'هذا الشهر');
    }

    private function buildTimeline(\Carbon\Carbon $start, \Carbon\Carbon $end, string $label): array
    {
        $activities = ActivityLog::whereBetween('created_at', [$start, $end])
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $events = $activities->map(fn ($a) => [
            'time' => $a->created_at?->format('H:i') ?? '00:00',
            'date' => $a->created_at?->format('Y-m-d') ?? '0000-00-00',
            'type' => $a->type?->value ?? 'unknown',
            'type_label' => $a->type?->label() ?? 'غير معروف',
            'description' => $a->description ?? '',
            'user' => $a->user?->name ?? 'النظام',
            'entity_type' => $a->entity_type,
            'entity_id' => $a->entity_id,
            'color' => $a->type ? $this->getActivityColor($a->type) : 'slate',
            'icon' => $a->type ? $this->getActivityIcon($a->type) : '',
        ])->toArray();

        $summary = $this->generateSummary($activities, $label);

        return [
            'period' => $label,
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'events' => $events,
            'count' => count($events),
            'summary' => $summary,
        ];
    }

    private function generateSummary($activities, string $label): string
    {
        $counts = $activities->groupBy(fn ($a) => $a->type?->value ?? 'unknown')
            ->map(fn ($items) => $items->count())
            ->toArray();

        $parts = [];
        if (($counts[ActivityType::ServiceCreated->value] ?? 0) > 0) {
            $parts[] = ($counts[ActivityType::ServiceCreated->value]) . ' خدمة جديدة';
        }
        if (($counts[ActivityType::RequestCreated->value] ?? 0) > 0) {
            $parts[] = ($counts[ActivityType::RequestCreated->value]) . ' طلب جديد';
        }
        if (($counts[ActivityType::RequestResolved->value] ?? 0) > 0) {
            $parts[] = ($counts[ActivityType::RequestResolved->value]) . ' طلب محلول';
        }
        if (($counts[ActivityType::OpportunityCreated->value] ?? 0) > 0) {
            $parts[] = ($counts[ActivityType::OpportunityCreated->value]) . ' فرصة جديدة';
        }
        if (($counts[ActivityType::EventCreated->value] ?? 0) > 0) {
            $parts[] = ($counts[ActivityType::EventCreated->value]) . ' فعالية جديدة';
        }

        if (empty($parts)) {
            return "لا توجد نشاطات في {$label}.";
        }

        return "في {$label}: " . implode('، ', $parts) . ".";
    }

    private function getActivityColor(ActivityType $type): string
    {
        return match($type) {
            ActivityType::ServiceCreated, ActivityType::ServiceUpdated => 'emerald',
            ActivityType::RequestCreated, ActivityType::RequestInProgress => 'amber',
            ActivityType::RequestResolved => 'blue',
            ActivityType::RequestCancelled => 'slate',
            ActivityType::OpportunityCreated, ActivityType::OpportunityClosed => 'purple',
            ActivityType::EventCreated, ActivityType::EventCancelled => 'indigo',
            default => 'slate',
        };
    }

    private function getActivityIcon(ActivityType $type): string
    {
        return match($type) {
            ActivityType::ServiceCreated => 'M11.42 15.17 17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63',
            ActivityType::ServiceUpdated => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
            ActivityType::RequestCreated => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 003 6h.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M3.75 6v9m0 0h.75',
            ActivityType::RequestResolved => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            ActivityType::OpportunityCreated => 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z',
            ActivityType::EventCreated => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
            default => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z',
        };
    }
}
