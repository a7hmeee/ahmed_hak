<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use App\Models\Request;
use App\Models\Service;
use App\Models\ServiceRating;
use Livewire\Component;

class CommunityIntelligence extends Component
{
    public array $urgentNeeds = [];
    public int $pressureScore = 0;
    public string $pressureLabel = '';
    public ?array $activeDomain = null;
    public array $resolutionRate = ['open' => 0, 'resolved' => 0, 'total' => 0, 'rate' => 0, 'label' => ''];
    public array $healthStatus = ['status' => '', 'explanation' => '', 'color' => ''];
    public array $activities = [];
    public bool $hasData = false;
    public array $insights = [];
    public array $alerts = [];

    public function mount(): void
    {
        $hasAnyData = Service::exists()
            || Request::exists()
            || Opportunity::exists()
            || ActivityLog::exists();

        if (!$hasAnyData) {
            $this->hasData = false;
            return;
        }

        $this->detectUrgentNeeds();
        $this->computePressureIndex();
        $this->findActiveDomain();
        $this->computeResolutionRate();
        $this->determineHealthStatus();
        $this->fetchActivitySignal();
        $this->generateInsights();
        $this->generateAlerts();

        $this->hasData = true;
    }

    private function detectUrgentNeeds(): void
    {
        $this->urgentNeeds = Request::whereIn('status', ['open', 'in_progress'])
            ->orderByRaw("CASE urgency_level WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END")
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($r) => [
                'title' => $r->title,
                'category' => $r->category,
                'urgency' => $r->urgency_level->label(),
                'color' => $r->urgency_level->color(),
                'created' => $r->created_at->diffForHumans(),
            ])
            ->toArray();
    }

    private function computePressureIndex(): void
    {
        $counts = Request::whereIn('status', ['open', 'in_progress'])
            ->selectRaw("urgency_level, COUNT(*) as count")
            ->groupBy('urgency_level')
            ->pluck('count', 'urgency_level');

        $score = 0;
        $score += ($counts['critical'] ?? 0) * 5;
        $score += ($counts['high'] ?? 0) * 3;
        $score += ($counts['medium'] ?? 0) * 2;
        $score += ($counts['low'] ?? 0) * 1;

        $this->pressureScore = $score;

        $this->pressureLabel = match (true) {
            $score === 0 => 'Stable',
            $score <= 10 => 'Low Activity',
            $score <= 30 => 'Moderate Pressure',
            default => 'High Pressure',
        };
    }

    private function findActiveDomain(): void
    {
        $serviceCategories = Service::where('availability_status', 'active')
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category');

        $requestCategories = Request::whereIn('status', ['open', 'in_progress'])
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category');

        $combined = collect()
            ->merge($serviceCategories->get())
            ->merge($requestCategories->get())
            ->groupBy('category')
            ->map(fn ($items) => [
                'category' => $items->first()->category,
                'count' => $items->sum('count'),
            ])
            ->sortByDesc('count')
            ->values();

        $top = $combined->first();

        $this->activeDomain = $top && $top['count'] > 0
            ? ['category' => $top['category'], 'count' => $top['count']]
            : null;
    }

    private function computeResolutionRate(): void
    {
        $open = Request::where('status', 'open')->count();
        $resolved = Request::where('status', 'resolved')->count();
        $total = $open + $resolved;

        $rate = $total > 0 ? round(($resolved / $total) * 100) : 0;

        $label = match (true) {
            $rate <= 40 => 'Critical backlog',
            $rate <= 70 => 'Moderate resolution',
            default => 'Healthy system',
        };

        $this->resolutionRate = [
            'open' => $open,
            'resolved' => $resolved,
            'total' => $total,
            'rate' => $rate,
            'label' => $label,
        ];
    }

    private function determineHealthStatus(): void
    {
        $counts = Request::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'open' AND urgency_level = 'critical' THEN 1 ELSE 0 END) as critical_count,
                SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_count
            ")->first();

        $criticalCount = (int) ($counts->critical_count ?? 0);
        $openCount = (int) ($counts->open_count ?? 0);
        $resolvedCount = (int) ($counts->resolved_count ?? 0);

        if ($criticalCount > 5) {
            $this->healthStatus = [
                'status' => 'Community Under Stress',
                'explanation' => "{$criticalCount} critical requests need immediate attention. Community resources are stretched thin.",
                'color' => 'red',
            ];
        } elseif ($openCount > $resolvedCount && $openCount > 0) {
            $this->healthStatus = [
                'status' => 'Growing Demand',
                'explanation' => "More requests are coming in ({$openCount}) than being resolved ({$resolvedCount}). Demand exceeds capacity.",
                'color' => 'amber',
            ];
        } elseif ($resolvedCount > $openCount && $resolvedCount > 0) {
            $this->healthStatus = [
                'status' => 'Stable Community',
                'explanation' => "Resolution rate is positive. The community is effectively managing its needs.",
                'color' => 'emerald',
            ];
        } else {
            $this->healthStatus = [
                'status' => 'Normal Activity',
                'explanation' => 'Community activity levels are balanced with no unusual patterns detected.',
                'color' => 'blue',
            ];
        }
    }

    private function fetchActivitySignal(): void
    {
        $this->activities = ActivityLog::latest('created_at')
            ->limit(15)
            ->with('user')
            ->get()
            ->map(fn ($log) => [
                'type' => $log->type->label(),
                'description' => $log->description,
                'time' => $log->created_at->diffForHumans(),
                'user' => $log->user?->name,
            ])
            ->toArray();
    }

    private function generateInsights(): void
    {
        $this->insights = [];

        $mostRequestedServices = Service::withCount('requests')->whereHas('requests')->orderBy('requests_count', 'desc')->take(5)->get();
        if ($mostRequestedServices->isNotEmpty()) {
            $this->insights[] = [
                'icon' => 'chart',
                'title' => 'الخدمات الأكثر طلباً',
                'description' => $mostRequestedServices->take(3)->pluck('title')->implode('، '),
                'importance' => 'high',
                'value' => $mostRequestedServices->first()->requests_count . ' طلب',
            ];
        }

        $topRated = ServiceRating::selectRaw('service_id, AVG(rating) as avg_rating, COUNT(*) as count')
            ->groupBy('service_id')->having('count', '>=', 2)->orderBy('avg_rating', 'desc')->take(3)->with('service')->get();
        if ($topRated->isNotEmpty()) {
            $this->insights[] = [
                'icon' => 'star',
                'title' => 'الخدمات الأعلى تقييماً',
                'description' => $topRated->pluck('service.title')->implode('، '),
                'importance' => 'info',
                'value' => number_format($topRated->first()->avg_rating, 1) . ' / 5',
            ];
        }

        $popularCategories = Service::selectRaw('category, COUNT(*) as count')->where('availability_status', 'active')
            ->groupBy('category')->orderBy('count', 'desc')->take(3)->get();
        if ($popularCategories->isNotEmpty()) {
            $this->insights[] = [
                'icon' => 'category',
                'title' => 'الفئات الأكثر نشاطاً',
                'description' => 'الخدمات في فئة ' . $popularCategories->first()->category?->label() . ' هي الأكثر توفراً',
                'importance' => 'info',
                'value' => $popularCategories->first()->count . ' خدمة',
            ];
        }

        $topOpportunities = OpportunityApplication::selectRaw('opportunity_id, COUNT(*) as count')
            ->groupBy('opportunity_id')->orderBy('count', 'desc')->take(3)->with('opportunity')->get();
        if ($topOpportunities->isNotEmpty()) {
            $this->insights[] = [
                'icon' => 'users',
                'title' => 'الفرص الأكثر إقبالاً',
                'description' => $topOpportunities->pluck('opportunity.title')->implode('، '),
                'importance' => 'high',
                'value' => $topOpportunities->first()->count . ' متقدم',
            ];
        }

        $avgCloseTime = Request::where('status', 'resolved')->selectRaw('AVG( julianday(updated_at) - julianday(created_at) ) as avg_days')->first();
        if ($avgCloseTime && $avgCloseTime->avg_days) {
            $this->insights[] = [
                'icon' => 'clock',
                'title' => 'متوسط زمن إغلاق الطلبات',
                'description' => 'يستغرق إغلاق الطلب في المتوسط',
                'importance' => 'info',
                'value' => round($avgCloseTime->avg_days) . ' يوم',
            ];
        }

        $topEvents = EventRegistration::selectRaw('event_id, COUNT(*) as count')
            ->groupBy('event_id')->orderBy('count', 'desc')->take(3)->with('event')->get();
        if ($topEvents->isNotEmpty()) {
            $this->insights[] = [
                'icon' => 'calendar',
                'title' => 'الفعاليات الأعلى تسجيلاً',
                'description' => $topEvents->pluck('event.title')->implode('، '),
                'importance' => 'info',
                'value' => $topEvents->first()->count . ' مسجل',
            ];
        }
    }

    private function generateAlerts(): void
    {
        $this->alerts = [];

        $criticalOpen = Request::where('status', 'open')->where('urgency_level', 'critical')->count();
        if ($criticalOpen > 3) {
            $this->alerts[] = [
                'type' => 'critical',
                'title' => 'ازدحام في الطلبات العاجلة',
                'description' => "يوجد {$criticalOpen} طلب عاجل بحاجة إلى تدخل فوري.",
            ];
        }

        $activeServiceCountsByCategory = Service::where('availability_status', 'active')
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $categoriesWithHighDemand = Request::where('status', 'open')
            ->selectRaw('category, COUNT(*) as count')->groupBy('category')
            ->having('count', '>', 5)->orderBy('count', 'desc')->get();
        foreach ($categoriesWithHighDemand as $cat) {
            $serviceCount = $activeServiceCountsByCategory[$cat->category->value] ?? 0;
            if ($serviceCount === 0) {
                $this->alerts[] = [
                    'type' => 'warning',
                    'title' => 'نقص في مقدمي الخدمة',
                    'description' => "فئة {$cat->category?->label()} لديها {$cat->count} طلب مفتوح ولكن لا يوجد مقدمي خدمة نشطين.",
                ];
            } elseif ($cat->count > $serviceCount * 3) {
                $this->alerts[] = [
                    'type' => 'warning',
                    'title' => 'ضغط على مقدمي الخدمة',
                    'description' => "فئة {$cat->category?->label()} بها طلبات أكثر بـ" . round($cat->count / max($serviceCount, 1)) . " مرات من مقدمي الخدمة.",
                ];
            }
        }

        $noVerification = Service::where('verification_status', 'pending')->count();
        if ($noVerification > 5) {
            $this->alerts[] = [
                'type' => 'info',
                'title' => 'خدمات بانتظار التحقق',
                'description' => "يوجد {$noVerification} خدمة تنتظر التحقق من قبل الإدارة.",
            ];
        }
    }

    public function render()
    {
        return view('livewire.community-intelligence')
            ->layout('layouts.dashboard', ['heading' => 'ذكاء المجتمع']);
    }
}
