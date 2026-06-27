<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Request;
use App\Models\Service;
use App\Enums\UrgencyLevel;
use Livewire\Component;

class CommunityPulse extends Component
{
    public ?array $mostUrgent = null;
    public ?array $mostActiveCategory = null;
    public ?array $recentActivity = null;
    public ?array $recentlyResolved = null;
    public bool $hasData = false;

    public function mount(): void
    {
        $urgentRequest = Request::where('status', 'open')
            ->orderByRaw("CASE urgency_level WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END")
            ->with('user')
            ->first();

        if ($urgentRequest) {
            $this->mostUrgent = [
                'title' => $urgentRequest->title,
                'urgency' => $urgentRequest->urgency_level?->label() ?? '',
                'color' => $urgentRequest->urgency_level?->color() ?? '',
                'user' => $urgentRequest->user->name,
            ];
        }

        $categoryCounts = Service::selectRaw('category, COUNT(*) as count')
            ->where('availability_status', 'active')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->first();

        if (!$categoryCounts || $categoryCounts->count === 0) {
            $categoryCounts = Request::selectRaw('category, COUNT(*) as count')
                ->where('status', 'open')
                ->groupBy('category')
                ->orderBy('count', 'desc')
                ->first();
        }

        if ($categoryCounts) {
            $this->mostActiveCategory = [
                'category' => $categoryCounts->category?->label() ?? '',
                'count' => $categoryCounts->count,
            ];
        }

        $lastActivity = ActivityLog::latest('created_at')
            ->with('user')
            ->first();

        if ($lastActivity) {
            $this->recentActivity = [
                'description' => $lastActivity->description,
                'time' => $lastActivity->created_at->diffForHumans(),
                'user' => $lastActivity->user?->name,
            ];
        }

        $resolved = Request::where('status', 'resolved')
            ->latest('updated_at')
            ->with('user')
            ->first();

        if ($resolved) {
            $this->recentlyResolved = [
                'title' => $resolved->title,
                'user' => $resolved->user->name,
                'time' => $resolved->updated_at->diffForHumans(),
            ];
        }

        $this->hasData = $this->mostUrgent || $this->mostActiveCategory || $this->recentActivity || $this->recentlyResolved;
    }

    public function render()
    {
        return view('livewire.community-pulse');
    }
}
