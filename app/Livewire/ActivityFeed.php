<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Livewire\Component;

class ActivityFeed extends Component
{
    public array $activities = [];
    public bool $hasData = false;

    public function mount(): void
    {
        $this->activities = ActivityLog::latest('created_at')
            ->limit(10)
            ->with('user')
            ->get()
            ->map(fn ($log) => [
                'type' => $log->type->label(),
                'type_icon' => $log->type->icon(),
                'description' => $log->description,
                'time' => $log->created_at->diffForHumans(),
                'user' => $log->user?->name,
            ])
            ->toArray();

        $this->hasData = count($this->activities) > 0;
    }

    public function render()
    {
        return view('livewire.activity-feed');
    }
}
