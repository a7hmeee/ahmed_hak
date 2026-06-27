<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\EventStatus;
use App\Enums\Role;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class EventsManager extends Component
{
    use WithPagination;

    #[Url(as: 'f')]
    public string $filterTimeframe = 'upcoming';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public array $form = [
        'title' => '',
        'description' => '',
        'event_date' => '',
        'location_text' => '',
        'location_lat' => '',
        'location_lng' => '',
        'max_attendees' => '',
    ];

    public ?int $confirmingDeleteId = null;

    protected function rules(): array
    {
        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string'],
            'form.event_date' => ['required', 'date', 'after_or_equal:now'],
            'form.location_text' => ['nullable', 'string', 'max:255'],
            'form.location_lat' => ['required', 'numeric', 'between:-90,90'],
            'form.location_lng' => ['required', 'numeric', 'between:-180,180'],
            'form.max_attendees' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected array $validationAttributes = [
        'form.title' => 'العنوان',
        'form.description' => 'الوصف',
        'form.event_date' => 'تاريخ الفعالية',
        'form.location_text' => 'الموقع',
        'form.location_lat' => 'خط العرض',
        'form.location_lng' => 'خط الطول',
        'form.max_attendees' => 'العدد الأقصى للحضور',
    ];

    #[Computed]
    public function events()
    {
        $now = now();
        $user = auth()->user();
        $userId = $user->id;

        return Event::query()
            ->with('user')
            ->withCount('registrations')
            ->withExists(['registrations as user_registered' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $userId))
            ->when($this->filterTimeframe === 'upcoming', function ($q) use ($now) {
                $q->where('event_date', '>=', $now)
                  ->where('status', EventStatus::Scheduled);
            })
            ->when($this->filterTimeframe === 'ongoing', function ($q) use ($now) {
                $q->where('event_date', '<=', $now)
                  ->where('status', '!=', EventStatus::Finished)
                  ->where('status', '!=', EventStatus::Cancelled);
            })
            ->when($this->filterTimeframe === 'finished', function ($q) {
                $q->whereIn('status', [EventStatus::Finished, EventStatus::Cancelled]);
            })
            ->when($this->filterTimeframe === 'all', function ($q) {
            })
            ->orderBy('event_date')
            ->paginate(10);
    }

    public function create()
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showFormModal = true;
    }

    public function edit(int $id)
    {
        $event = Event::findOrFail($id);
        $this->editingId = $event->id;
        $this->form = [
            'title' => $event->title,
            'description' => $event->description,
            'event_date' => $event->event_date->format('Y-m-d\TH:i'),
            'location_text' => $event->location_text ?? '',
            'location_lat' => (string) $event->location_lat,
            'location_lng' => (string) $event->location_lng,
            'max_attendees' => (string) ($event->max_attendees ?? ''),
        ];
        $this->showFormModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $event = Event::findOrFail($this->editingId);
            $event->update([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'event_date' => $this->form['event_date'],
                'location_text' => $this->form['location_text'] ?: null,
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'max_attendees' => $this->form['max_attendees'] ? (int) $this->form['max_attendees'] : null,
            ]);

            ActivityLog::log(ActivityType::EventCreated, $event, 'Event updated: '.$event->title);
        } else {
            $event = auth()->user()->events()->create([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'event_date' => $this->form['event_date'],
                'location_text' => $this->form['location_text'] ?: null,
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'max_attendees' => $this->form['max_attendees'] ? (int) $this->form['max_attendees'] : null,
                'status' => EventStatus::Scheduled,
            ]);

            ActivityLog::log(ActivityType::EventCreated, $event, 'Event created: '.$event->title);

            $admins = User::where('role', Role::Admin)->pluck('id');
            foreach ($admins as $adminId) {
                Notification::send($adminId, [
                    'from_user_id' => auth()->id(),
                    'type' => 'event_created',
                    'title' => 'فعالية جديدة',
                    'body' => 'تم إنشاء فعالية جديدة: '.$event->title,
                    'entity_type' => 'Event',
                    'entity_id' => $event->id,
                ]);
            }
        }

        $this->showFormModal = false;
        $this->resetForm();
        $this->resetPage();
    }

    public function cancelEvent(int $id)
    {
        $event = Event::findOrFail($id);
        $event->update(['status' => EventStatus::Cancelled]);

        ActivityLog::log(ActivityType::EventCancelled, $event, 'Event cancelled: '.$event->title);

        $attendees = $event->registrations()->pluck('user_id');
        foreach ($attendees as $attendeeId) {
            Notification::send($attendeeId, [
                'from_user_id' => auth()->id(),
                'type' => 'event_cancelled',
                'title' => 'إلغاء فعالية',
                'body' => 'تم إلغاء الفعالية: '.$event->title,
                'entity_type' => 'Event',
                'entity_id' => $event->id,
            ]);
        }
    }

    public function confirmDelete(int $id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        $event = Event::findOrFail($this->confirmingDeleteId);
        $event->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'type' => ActivityType::EventCancelled,
            'entity_type' => 'Event',
            'entity_id' => $event->id,
            'description' => 'Event deleted: '.$event->title,
        ]);

        $this->confirmingDeleteId = null;
        $this->resetPage();
    }

    public function cancelDelete()
    {
        $this->confirmingDeleteId = null;
    }

    public function closeModal()
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function updatedFilterTimeframe()
    {
        $this->resetPage();
    }

    public function register(int $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->max_attendees && $event->registrations()->count() >= $event->max_attendees) {
            session()->flash('error', 'الحد الأقصى للحضور قد اكتمل.');
            return;
        }

        if ($event->registrations()->where('user_id', auth()->id())->exists()) {
            session()->flash('error', 'أنت مسجل بالفعل في هذه الفعالية.');
            return;
        }

        $event->registrations()->create([
            'user_id' => auth()->id(),
            'status' => 'registered',
        ]);

        ActivityLog::log(ActivityType::EventCreated, $event, 'User registered for event: '.$event->title);

        Notification::send($event->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'event_registration',
            'title' => 'تسجيل جديد في فعالية',
            'body' => 'تم تسجيل مستخدم جديد في فعاليتك: '.$event->title,
            'entity_type' => 'Event',
            'entity_id' => $event->id,
        ]);

        session()->flash('success', 'تم التسجيل في الفعالية بنجاح.');
    }

    public function unregister(int $eventId)
    {
        $event = Event::findOrFail($eventId);

        $registration = $event->registrations()->where('user_id', auth()->id())->first();

        if ($registration) {
            $registration->delete();
            session()->flash('success', 'تم إلغاء التسجيل في الفعالية.');
        }
    }

    private function resetForm(): void
    {
        $this->form = [
            'title' => '',
            'description' => '',
            'event_date' => '',
            'location_text' => '',
            'location_lat' => '',
            'location_lng' => '',
            'max_attendees' => '',
        ];
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.events-manager')
            ->layout('layouts.dashboard', ['heading' => 'الفعاليات']);
    }
}
