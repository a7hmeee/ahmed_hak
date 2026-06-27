<?php

namespace App\Livewire;

use App\Enums\EventStatus;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\ServiceRating;
use Livewire\Component;

class AdminEventDetail extends Component
{
    public Event $event;

    public function mount(Event $event): void
    {
        $this->event = $event->load('user');
    }

    public function checkIn(int $registrationId)
    {
        $reg = EventRegistration::findOrFail($registrationId);
        $reg->update(['status' => 'attended']);
        session()->flash('success', 'تم تسجيل الحضور.');
    }

    public function uncheckIn(int $registrationId)
    {
        $reg = EventRegistration::findOrFail($registrationId);
        $reg->update(['status' => 'registered']);
        session()->flash('success', 'تم إلغاء تسجيل الحضور.');
    }

    public function finishEvent()
    {
        $this->event->update(['status' => EventStatus::Finished]);
        session()->flash('success', 'تم إنهاء الفعالية.');
    }

    public function render()
    {
        $event = $this->event;

        $registrations = EventRegistration::with('user')
            ->where('event_id', $event->id)
            ->latest()
            ->get();

        $registered = $registrations->where('status', 'registered');
        $attended = $registrations->where('status', 'attended');
        $attendanceRate = $registrations->count() > 0
            ? round(($attended->count() / $registrations->count()) * 100)
            : 0;

        $remainingSeats = $event->max_attendees
            ? $event->max_attendees - $registrations->count()
            : null;

        $activityLogs = ActivityLog::where('entity_type', 'Event')
            ->where('entity_id', $event->id)
            ->latest()
            ->take(50)
            ->get();

        return view('livewire.admin-event-detail', compact(
            'event', 'registrations', 'registered', 'attended',
            'attendanceRate', 'remainingSeats', 'activityLogs'
        ))->layout('layouts.dashboard', ['heading' => $event->title]);
    }
}
