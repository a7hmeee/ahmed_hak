<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\EventStatus;
use App\Enums\OpportunityStatus;
use App\Enums\RequestStatus;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
use App\Models\ActivityLog;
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

class PublicLanding extends Component
{
    public function volunteerForRequest(int $requestId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request = Request::findOrFail($requestId);

        if ($request->user_id === auth()->id()) {
            session()->flash('error', 'لا يمكنك التطوع في طلبك الخاص.');
            return;
        }

        $existing = RequestVolunteer::where('request_id', $requestId)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existing) {
            RequestVolunteer::where('request_id', $requestId)
                ->where('user_id', auth()->id())
                ->delete();
            session()->flash('success', 'تم إلغاء تطوعك في هذا الطلب.');
        } else {
            RequestVolunteer::create([
                'request_id' => $requestId,
                'user_id' => auth()->id(),
            ]);

            ActivityLog::log(ActivityType::RequestInProgress, $request, 'تطوع جديد: '.auth()->user()->name.' على طلب '.$request->title);

            Notification::send($request->user_id, [
                'from_user_id' => auth()->id(),
                'type' => 'request_volunteer',
                'title' => 'متطوع جديد لطلبك',
                'body' => auth()->user()->name.' تطوع لمساعدتك في: '.$request->title,
                'entity_type' => 'request',
                'entity_id' => $request->id,
            ]);

            session()->flash('success', 'تم التطوع في الطلب بنجاح!');
        }
    }

    public function registerForEvent(int $eventId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $event = Event::findOrFail($eventId);

        if ($event->max_attendees && $event->registrations()->count() >= $event->max_attendees) {
            session()->flash('error', 'الحد الأقصى للحضور قد اكتمل.');
            return;
        }

        $existing = EventRegistration::where('event_id', $eventId)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existing) {
            EventRegistration::where('event_id', $eventId)
                ->where('user_id', auth()->id())
                ->delete();
            session()->flash('success', 'تم إلغاء تسجيلك في الفعالية.');
        } else {
            EventRegistration::create([
                'event_id' => $eventId,
                'user_id' => auth()->id(),
                'status' => 'registered',
            ]);

            ActivityLog::log(ActivityType::EventCreated, $event, 'تسجيل جديد: '.auth()->user()->name.' في فعالية '.$event->title);

            Notification::send($event->user_id, [
                'from_user_id' => auth()->id(),
                'type' => 'event_registration',
                'title' => 'تسجيل جديد في فعاليتك',
                'body' => auth()->user()->name.' سجل في فعالية: '.$event->title,
                'entity_type' => 'event',
                'entity_id' => $event->id,
            ]);

            session()->flash('success', 'تم التسجيل في الفعالية بنجاح!');
        }
    }

    public function applyForOpportunity(int $opportunityId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $opp = Opportunity::findOrFail($opportunityId);

        $existing = OpportunityApplication::where('opportunity_id', $opportunityId)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existing) {
            OpportunityApplication::where('opportunity_id', $opportunityId)
                ->where('user_id', auth()->id())
                ->delete();
            session()->flash('success', 'تم إلغاء تقديمك على هذه الفرصة.');
        } else {
            OpportunityApplication::create([
                'opportunity_id' => $opportunityId,
                'user_id' => auth()->id(),
                'status' => 'pending',
            ]);

            ActivityLog::log(ActivityType::OpportunityCreated, $opp, 'تقديم جديد: '.auth()->user()->name.' على فرصة '.$opp->title);

            Notification::send($opp->user_id, [
                'from_user_id' => auth()->id(),
                'type' => 'opportunity_application',
                'title' => 'متقدم جديد لفرصتك',
                'body' => auth()->user()->name.' تقدم على فرصة: '.$opp->title,
                'entity_type' => 'opportunity',
                'entity_id' => $opp->id,
            ]);

            session()->flash('success', 'تم التقديم على الفرصة بنجاح!');
        }
    }

    #[Computed]
    public function activeServices()
    {
        return Service::with('user')
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->where('availability_status', ServiceStatus::Active)
            ->latest()
            ->take(6)
            ->get();
    }

    #[Computed]
    public function openRequests()
    {
        $userId = auth()->id();

        return Request::with('user')
            ->withCount('volunteers')
            ->withExists(['volunteers as user_is_volunteer' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->where('status', RequestStatus::Open)
            ->latest()
            ->take(6)
            ->get();
    }

    #[Computed]
    public function activeOpportunities()
    {
        $userId = auth()->id();

        return Opportunity::with('user')
            ->withCount('applications')
            ->withExists(['applications as user_applied' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->where('status', OpportunityStatus::Active)
            ->where(function ($q) {
                $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now());
            })
            ->latest()
            ->take(6)
            ->get();
    }

    #[Computed]
    public function upcomingEvents()
    {
        $userId = auth()->id();

        return Event::with('user')
            ->withCount('registrations')
            ->withExists(['registrations as user_registered' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->where('event_date', '>=', now())
            ->where('status', EventStatus::Scheduled)
            ->orderBy('event_date')
            ->take(6)
            ->get();
    }

    #[Computed]
    public function healthScore()
    {
        $servicesCount = Service::where('availability_status', ServiceStatus::Active)->count();
        $openRequests = Request::where('status', RequestStatus::Open)->count();
        $activeOpps = Opportunity::where('status', OpportunityStatus::Active)
            ->where(function ($q) { $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()); })
            ->count();
        $upcomingEvents = Event::where('event_date', '>=', now())->where('status', EventStatus::Scheduled)->count();
        $totalRegistrations = EventRegistration::count();
        $totalApplications = OpportunityApplication::count();
        $totalRatings = ServiceRating::count();

        $score = 60
            + min($servicesCount * 3, 15)
            + min($activeOpps * 2, 8)
            + min($upcomingEvents * 3, 7)
            + min($totalRegistrations, 5)
            + min($totalApplications, 5)
            - min($openRequests * 2, 10);

        $score = max(0, min(100, $score));

        $color = match (true) {
            $score >= 80 => 'emerald',
            $score >= 60 => 'blue',
            $score >= 40 => 'amber',
            default => 'red',
        };

        $status = match (true) {
            $score >= 80 => 'ممتاز',
            $score >= 60 => 'جيد',
            $score >= 40 => 'متوسط',
            default => 'ضعيف',
        };

        return [
            'score' => $score,
            'color' => $color,
            'status' => $status,
        ];
    }

    #[Computed]
    public function stats()
    {
        return [
            'services' => Service::where('availability_status', ServiceStatus::Active)->count(),
            'requests' => Request::where('status', RequestStatus::Open)->count(),
            'opportunities' => Opportunity::where('status', OpportunityStatus::Active)
                ->where(function ($q) { $q->whereNull('expiry_date')->orWhere('expiry_date', '>=', now()); })
                ->count(),
            'events' => Event::where('event_date', '>=', now())->where('status', EventStatus::Scheduled)->count(),
            'registrations' => EventRegistration::count(),
            'applications' => OpportunityApplication::count(),
            'ratings' => ServiceRating::count(),
        ];
    }

    #[Computed]
    public function recentActivity()
    {
        return ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.public-landing')
            ->layout('layouts.public');
    }
}
