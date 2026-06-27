<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Request;
use App\Models\Service;
use App\Models\ServiceRating;
use Livewire\Component;

class AdminServiceDetail extends Component
{
    public Service $service;

    public function mount(Service $service): void
    {
        $this->service = $service->load(['user', 'ratings.user']);
    }

    public function render()
    {
        $service = $this->service;

        $requests = Request::with('user')
            ->where('service_id', $service->id)
            ->withCount('volunteers')
            ->latest()
            ->get();

        $ratings = ServiceRating::with('user')
            ->where('service_id', $service->id)
            ->latest()
            ->get();

        $avgRating = $ratings->avg('rating');
        $ratingsCount = $ratings->count();

        $activityLogs = ActivityLog::where('entity_type', 'Service')
            ->where('entity_id', $service->id)
            ->orWhere(function ($q) use ($service) {
                $q->where('entity_type', 'Request')
                  ->whereIn('entity_id', Request::where('service_id', $service->id)->pluck('id'));
            })
            ->latest()
            ->take(50)
            ->get();

        return view('livewire.admin-service-detail', compact(
            'service', 'requests', 'ratings', 'avgRating', 'ratingsCount', 'activityLogs'
        ))->layout('layouts.dashboard', ['heading' => $service->title]);
    }
}
