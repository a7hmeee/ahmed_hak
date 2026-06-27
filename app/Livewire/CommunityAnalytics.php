<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Request;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CommunityAnalytics extends Component
{
    public array $requestsByCategory = [];
    public array $urgencyDistribution = [];
    public array $ratio = [];
    public array $activityTimeline = [];
    public array $topServiceCategories = [];
    public bool $hasData = false;

    public function mount(): void
    {
        $serviceCount = Service::where('availability_status', 'active')->count();
        $requestCount = Request::where('status', 'open')->count();
        $opportunityCount = Opportunity::where('status', 'active')->count();
        $this->hasData = ($serviceCount + $requestCount + $opportunityCount) > 0;

        if (!$this->hasData) {
            return;
        }

        $this->requestsByCategory = Request::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get()
            ->map(fn ($r) => ['category' => $r->category->value, 'count' => $r->count])
            ->toArray();

        $this->urgencyDistribution = Request::selectRaw('urgency_level, COUNT(*) as count')
            ->groupBy('urgency_level')
            ->orderBy('count', 'desc')
            ->get()
            ->map(fn ($r) => ['level' => $r->urgency_level->value, 'count' => $r->count])
            ->toArray();

        $this->ratio = [
            'services' => $serviceCount,
            'requests' => $requestCount,
            'opportunities' => $opportunityCount,
            'events' => Event::where('status', 'scheduled')->count(),
        ];

        $this->topServiceCategories = Service::selectRaw('category, COUNT(*) as count')
            ->where('availability_status', 'active')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['category' => $r->category->value, 'count' => $r->count])
            ->toArray();

        $this->activityTimeline = ActivityLog::selectRaw("DATE(created_at) as date, COUNT(*) as count")
            ->where('created_at', '>=', now()->subDays(14))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($r) => ['date' => $r->date, 'count' => $r->count])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.community-analytics')
            ->layout('layouts.dashboard', ['heading' => 'الإحصائيات']);
    }
}
