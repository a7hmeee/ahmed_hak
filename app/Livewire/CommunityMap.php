<?php

namespace App\Livewire;

use App\Models\Opportunity;
use App\Models\Request as RequestModel;
use App\Models\Service;
use Livewire\Component;

class CommunityMap extends Component
{
    public bool $showServices = true;
    public bool $showRequests = true;
    public bool $showOpportunities = true;
    public string $categoryFilter = '';
    public string $urgencyFilter = '';
    public bool $hasData = false;
    public int $totalMarkers = 0;
    public float $centerLat = 14.5;
    public float $centerLng = 121.0;

    public array $services = [];
    public array $requests = [];
    public array $opportunities = [];

    public function mount(): void
    {
        $this->loadMarkers();
    }

    public function toggleServices(): void
    {
        $this->showServices = !$this->showServices;
        $this->loadMarkers();
    }

    public function toggleRequests(): void
    {
        $this->showRequests = !$this->showRequests;
        $this->loadMarkers();
    }

    public function toggleOpportunities(): void
    {
        $this->showOpportunities = !$this->showOpportunities;
        $this->loadMarkers();
    }

    public function updatedCategoryFilter(): void
    {
        $this->loadMarkers();
    }

    public function updatedUrgencyFilter(): void
    {
        $this->loadMarkers();
    }

    private function loadMarkers(): void
    {
        $this->services = [];
        $this->requests = [];
        $this->opportunities = [];

        if ($this->showServices) {
            $query = Service::where('availability_status', 'active')
                ->where('verification_status', 'verified')
                ->whereNotNull('location_lat')
                ->whereNotNull('location_lng')
                ->limit(500);

            if ($this->categoryFilter) {
                $query->where('category', $this->categoryFilter);
            }

            $this->services = $query->get(['id', 'title', 'description', 'location_lat', 'location_lng', 'category', 'created_at'])
                ->toArray();
        }

        if ($this->showRequests) {
            $query = RequestModel::where('status', 'open')
                ->whereNotNull('location_lat')
                ->whereNotNull('location_lng')
                ->limit(500);

            if ($this->categoryFilter) {
                $query->where('category', $this->categoryFilter);
            }
            if ($this->urgencyFilter) {
                $query->where('urgency_level', $this->urgencyFilter);
            }

            $this->requests = $query->get(['id', 'title', 'description', 'location_lat', 'location_lng', 'category', 'urgency_level', 'created_at'])
                ->toArray();
        }

        if ($this->showOpportunities) {
            $query = Opportunity::where('status', 'active')
                ->whereNotNull('location_lat')
                ->whereNotNull('location_lng')
                ->limit(500);

            $this->opportunities = $query->get(['id', 'title', 'description', 'location_lat', 'location_lng', 'type', 'created_at'])
                ->toArray();
        }

        $this->totalMarkers = count($this->services) + count($this->requests) + count($this->opportunities);
        $this->hasData = $this->totalMarkers > 0;

        $allCoords = collect($this->services)
            ->merge($this->requests)
            ->merge($this->opportunities);

        if ($allCoords->isNotEmpty()) {
            $this->centerLat = $allCoords->avg('location_lat');
            $this->centerLng = $allCoords->avg('location_lng');
        }
    }

    public function render()
    {
        return view('livewire.community-map')
            ->layout('layouts.dashboard', ['heading' => 'خريطة المجتمع']);
    }
}
