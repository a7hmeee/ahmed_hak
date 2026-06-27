<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use App\Models\Request;
use App\Models\RequestVolunteer;
use App\Models\Service;
use App\Models\ServiceRating;
use Livewire\Attributes\Computed;
use Livewire\Component;

class UserProfile extends Component
{
    public string $tab = 'overview';

    public function mount(): void
    {
        $this->tab = request()->query('tab', 'overview');
    }

    public function markAsRead(int $id)
    {
        Notification::findOrFail($id)->markAsRead();
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
    }

    #[Computed]
    public function healthScore(): array
    {
        $user = auth()->user();
        $servicesCount = $user->services()->where('availability_status', 'active')->count();
        $openRequests = $user->requests()->where('status', 'open')->count();
        $opportunityCount = $user->opportunityApplications()->count();
        $eventCount = $user->eventRegistrations()->count();
        $ratingsGiven = $user->serviceRatings()->count();
        $volunteerCount = $user->requestVolunteers()->count();

        $score = 60
            + min($servicesCount * 4, 16)
            + min($volunteerCount * 3, 12)
            + min($opportunityCount * 2, 8)
            + min($eventCount * 2, 8)
            + min($ratingsGiven, 6)
            - min($openRequests * 2, 10);

        $score = max(0, min(100, $score));

        $color = match (true) {
            $score >= 80 => 'emerald',
            $score >= 60 => 'blue',
            $score >= 40 => 'amber',
            default => 'red',
        };

        return [
            'score' => $score,
            'color' => $color,
            'status' => match (true) {
                $score >= 80 => 'ممتاز',
                $score >= 60 => 'جيد',
                $score >= 40 => 'متوسط',
                default => 'ضعيف',
            },
        ];
    }

    #[Computed]
    public function stats(): array
    {
        $user = auth()->user();
        return [
            'services' => Service::where('user_id', $user->id)->count(),
            'service_requests' => Request::where('user_id', $user->id)->whereNotNull('service_id')->count(),
            'requests_created' => Request::where('user_id', $user->id)->count(),
            'requests_volunteered' => $user->requestVolunteers()->count(),
            'opportunities_applied' => $user->opportunityApplications()->count(),
            'events_registered' => $user->eventRegistrations()->count(),
            'ratings_given' => $user->serviceRatings()->count(),
            'notifications_unread' => $user->unreadNotifications()->count(),
        ];
    }

    #[Computed]
    public function myServices(): \Illuminate\Database\Eloquent\Collection
    {
        return Service::with('user')->withCount('requests')
            ->where('user_id', auth()->id())
            ->latest()->take(10)->get();
    }

    #[Computed]
    public function myRequests(): \Illuminate\Database\Eloquent\Collection
    {
        return Request::with('user', 'volunteers')
            ->where('user_id', auth()->id())
            ->latest()->take(10)->get();
    }

    #[Computed]
    public function myOpportunityApps(): \Illuminate\Database\Eloquent\Collection
    {
        return OpportunityApplication::with('opportunity.user')
            ->where('user_id', auth()->id())
            ->latest()->take(10)->get();
    }

    #[Computed]
    public function myEventRegistrations(): \Illuminate\Database\Eloquent\Collection
    {
        return EventRegistration::with('event')
            ->where('user_id', auth()->id())
            ->latest()->take(10)->get();
    }

    #[Computed]
    public function avgRatingReceived(): ?float
    {
        return ServiceRating::whereIn('service_id', auth()->user()->services()->pluck('id'))
            ->avg('rating');
    }

    public function render()
    {
        $user = auth()->user();
        $userId = $user->id;

        $myServiceRequests = Request::with('service')
            ->where('user_id', $userId)->whereNotNull('service_id')
            ->latest()->take(10)->get();

        $volunteeredRequestIds = RequestVolunteer::where('user_id', $userId)->pluck('request_id');
        $volunteeredRequests = Request::with('user')
            ->whereIn('id', $volunteeredRequestIds)
            ->latest()->take(10)->get();

        $myRatings = ServiceRating::with('service')
            ->where('user_id', $userId)->latest()->take(10)->get();

        $notifications = Notification::with('fromUser')
            ->where('user_id', $userId)->latest()->take(20)->get();
        $unreadCount = $user->unreadNotifications()->count();

        $recentActivity = collect()
            ->merge($this->myServices->map(fn($s) => ['type' => 'service', 'label' => 'أضاف خدمة', 'title' => $s->title, 'time' => $s->created_at]))
            ->merge($this->myRequests->map(fn($r) => ['type' => 'request', 'label' => 'أنشأ طلب', 'title' => $r->title, 'time' => $r->created_at]))
            ->merge($this->myOpportunityApps->map(fn($a) => ['type' => 'opportunity', 'label' => 'تقدم لفرصة', 'title' => $a->opportunity->title, 'time' => $a->created_at]))
            ->merge($this->myEventRegistrations->map(fn($e) => ['type' => 'event', 'label' => 'سجل في فعالية', 'title' => $e->event->title, 'time' => $e->created_at]))
            ->sortByDesc('time')->take(15);

        return view('livewire.user-profile', compact(
            'myServiceRequests', 'volunteeredRequests', 'myRatings',
            'notifications', 'unreadCount', 'recentActivity'
        ))->layout('layouts.public');
    }
}
