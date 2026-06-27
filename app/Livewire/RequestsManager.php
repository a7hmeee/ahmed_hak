<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\Category;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Enums\UrgencyLevel;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class RequestsManager extends Component
{
    use WithPagination;

    #[Url(as: 'u')]
    public string $filterUrgency = '';

    #[Url(as: 's')]
    public string $filterStatus = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public array $form = [
        'title' => '',
        'description' => '',
        'category' => '',
        'urgency_level' => 'medium',
        'location_lat' => '',
        'location_lng' => '',
        'contact_phone' => '',
    ];

    public ?int $confirmingDeleteId = null;

    protected function rules(): array
    {
        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string'],
            'form.category' => ['required', Rule::enum(Category::class)],
            'form.urgency_level' => ['required', Rule::enum(UrgencyLevel::class)],
            'form.location_lat' => ['required', 'numeric', 'between:-90,90'],
            'form.location_lng' => ['required', 'numeric', 'between:-180,180'],
            'form.contact_phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    protected array $validationAttributes = [
        'form.title' => 'العنوان',
        'form.description' => 'الوصف',
        'form.category' => 'الفئة',
        'form.urgency_level' => 'مستوى الأولوية',
        'form.location_lat' => 'خط العرض',
        'form.location_lng' => 'خط الطول',
        'form.contact_phone' => 'رقم الاتصال',
    ];

    #[Computed]
    public function requests()
    {
        $user = auth()->user();
        $userId = $user->id;

        return Request::query()
            ->with('user')
            ->withCount('volunteers')
            ->when(!$user->isAdmin(), function ($q) use ($userId, $user) {
                if ($user->isProvider()) {
                    $serviceIds = $user->services()->pluck('id');
                    $q->where(function ($q) use ($userId, $serviceIds) {
                        $q->where('user_id', $userId)
                          ->orWhereIn('service_id', $serviceIds);
                    });
                } else {
                    $q->where('user_id', $userId);
                }
            })
            ->when($this->filterUrgency, fn ($q) => $q->where('urgency_level', $this->filterUrgency))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->byUrgency()
            ->latest()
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
        $request = Request::findOrFail($id);
        $this->editingId = $request->id;
        $this->form = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category->value,
            'urgency_level' => $request->urgency_level->value,
            'location_lat' => (string) $request->location_lat,
            'location_lng' => (string) $request->location_lng,
            'contact_phone' => $request->contact_phone ?? '',
        ];
        $this->showFormModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $request = Request::findOrFail($this->editingId);
            $request->update([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'category' => $this->form['category'],
                'urgency_level' => $this->form['urgency_level'],
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'contact_phone' => $this->form['contact_phone'] ?: null,
            ]);

            ActivityLog::log(ActivityType::RequestCreated, $request, 'Request updated: '.$request->title);
        } else {
            $request = auth()->user()->requests()->create([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'category' => $this->form['category'],
                'urgency_level' => $this->form['urgency_level'],
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'contact_phone' => $this->form['contact_phone'] ?: null,
                'status' => RequestStatus::Open,
            ]);

            ActivityLog::log(ActivityType::RequestCreated, $request, 'New help request: '.$request->title);

            $providers = User::where('role', Role::Provider)->pluck('id');
            foreach ($providers as $providerId) {
                Notification::send($providerId, [
                    'from_user_id' => auth()->id(),
                    'type' => 'new_request',
                    'title' => 'طلب مساعدة جديد',
                    'body' => 'تم نشر طلب مساعدة جديد: '.$request->title,
                    'entity_type' => 'Request',
                    'entity_id' => $request->id,
                ]);
            }
        }

        $this->showFormModal = false;
        $this->resetForm();
        $this->resetPage();
    }

    public function markInProgress(int $id)
    {
        $request = Request::findOrFail($id);
        $request->update(['status' => RequestStatus::InProgress]);

        ActivityLog::log(ActivityType::RequestInProgress, $request, 'Request being handled: '.$request->title);

        Notification::send($request->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'request_in_progress',
            'title' => 'الطلب قيد المعالجة',
            'body' => 'يتم الآن معالجة طلبك: '.$request->title,
            'entity_type' => 'Request',
            'entity_id' => $request->id,
        ]);
    }

    public function markResolved(int $id)
    {
        $request = Request::findOrFail($id);
        $request->update(['status' => RequestStatus::Resolved]);

        ActivityLog::log(ActivityType::RequestResolved, $request, 'Request resolved: '.$request->title);

        Notification::send($request->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'request_resolved',
            'title' => 'تم حل الطلب',
            'body' => 'تم حل طلبك: '.$request->title,
            'entity_type' => 'Request',
            'entity_id' => $request->id,
        ]);
    }

    public function markCancelled(int $id)
    {
        $request = Request::findOrFail($id);
        $request->update(['status' => RequestStatus::Cancelled]);
    }

    public function confirmDelete(int $id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        $request = Request::findOrFail($this->confirmingDeleteId);
        $request->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'type' => ActivityType::RequestCreated,
            'entity_type' => 'Request',
            'entity_id' => $request->id,
            'description' => 'Request deleted: '.$request->title,
        ]);

        $admins = User::where('role', Role::Admin)->pluck('id');
        foreach ($admins as $adminId) {
            Notification::send($adminId, [
                'from_user_id' => auth()->id(),
                'type' => 'request_deleted',
                'title' => 'حذف طلب',
                'body' => 'تم حذف الطلب: '.$request->title,
                'entity_type' => 'Request',
                'entity_id' => $request->id,
            ]);
        }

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

    public function updatedFilterUrgency()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    private function resetForm(): void
    {
        $this->form = [
            'title' => '',
            'description' => '',
            'category' => '',
            'urgency_level' => 'medium',
            'location_lat' => '',
            'location_lng' => '',
            'contact_phone' => '',
        ];
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.requests-manager')
            ->layout('layouts.dashboard', ['heading' => 'الطلبات']);
    }
}
