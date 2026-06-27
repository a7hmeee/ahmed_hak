<?php

namespace App\Livewire;

use App\Models\Opportunity;
use App\Models\Request;
use App\Models\Service;
use Livewire\Component;

class CommunityMapPreview extends Component
{
    public array $services = [];
    public array $requests = [];
    public array $opportunities = [];
    public bool $hasData = false;
    public int $totalMarkers = 0;

    public function mount(): void
    {
        $this->services = Service::where('availability_status', 'active')
            ->where('verification_status', 'verified')
            ->whereNotNull('location_lat')
            ->whereNotNull('location_lng')
            ->limit(20)
            ->get(['id', 'title', 'location_lat', 'location_lng'])
            ->toArray();

        $this->requests = Request::where('status', 'open')
            ->whereNotNull('location_lat')
            ->whereNotNull('location_lng')
            ->limit(20)
            ->get(['id', 'title', 'location_lat', 'location_lng'])
            ->toArray();

        $this->opportunities = Opportunity::where('status', 'active')
            ->whereNotNull('location_lat')
            ->whereNotNull('location_lng')
            ->limit(20)
            ->get(['id', 'title', 'location_lat', 'location_lng'])
            ->toArray();

        $this->totalMarkers = count($this->services) + count($this->requests) + count($this->opportunities);
        $this->hasData = $this->totalMarkers > 0;
    }

    public function render()
    {
        return view('livewire.community-map-preview');
    }
}
