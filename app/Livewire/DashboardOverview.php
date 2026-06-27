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

class DashboardOverview extends Component
{
    public int $servicesCount = 0;
    public int $requestsCount = 0;
    public int $opportunitiesCount = 0;
    public int $eventsTodayCount = 0;
    public int $registrationsCount = 0;
    public int $applicationsCount = 0;
    public int $ratingsCount = 0;
    public float $avgRating = 0;
    public string $subtitle = '';
    public bool $hasData = false;

    public function mount(): void
    {
        $this->servicesCount = Service::where('availability_status', 'active')
            ->where('verification_status', 'verified')
            ->count();

        $this->requestsCount = Request::where('status', 'open')->count();

        $this->opportunitiesCount = Opportunity::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', now());
            })
            ->count();

        $this->eventsTodayCount = Event::whereDate('event_date', today())
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->count();

        $this->registrationsCount = EventRegistration::count();
        $this->applicationsCount = OpportunityApplication::count();
        $this->ratingsCount = ServiceRating::count();
        $this->avgRating = ServiceRating::avg('rating') ?? 0;

        $this->hasData = ($this->servicesCount + $this->requestsCount + $this->opportunitiesCount + $this->eventsTodayCount + $this->registrationsCount + $this->applicationsCount + $this->ratingsCount) > 0;

        $parts = [];
        if ($this->servicesCount > 0) $parts[] = number_format($this->servicesCount) . ' خدمة نشطة';
        if ($this->requestsCount > 0) $parts[] = number_format($this->requestsCount) . ' طلب مفتوح';
        if ($this->opportunitiesCount > 0) $parts[] = number_format($this->opportunitiesCount) . ' فرصة متاحة';
        if ($this->eventsTodayCount > 0) $parts[] = number_format($this->eventsTodayCount) . ' فعالية اليوم';
        if ($this->registrationsCount > 0) $parts[] = number_format($this->registrationsCount) . ' تسجيل في فعاليات';
        if ($this->applicationsCount > 0) $parts[] = number_format($this->applicationsCount) . ' تقديم على فرص';
        if ($this->ratingsCount > 0) $parts[] = number_format($this->ratingsCount) . ' تقييم';

        $this->subtitle = $this->hasData
            ? implode(' • ', $parts)
            : 'لا توجد نشاطات مجتمعية بعد';
    }

    public function render()
    {
        return view('livewire.dashboard-overview')
            ->layout('layouts.dashboard', ['heading' => 'لوحة التحكم']);
    }
}
