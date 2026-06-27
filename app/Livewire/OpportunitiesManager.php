<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\OpportunityStatus;
use App\Enums\OpportunityType;
use App\Enums\Role;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OpportunitiesManager extends Component
{
    use WithPagination;

    #[Url(as: 't')]
    public string $filterType = '';

    #[Url(as: 's')]
    public string $filterStatus = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public array $form = [
        'title' => '',
        'description' => '',
        'type' => '',
        'location_text' => '',
        'location_lat' => '',
        'location_lng' => '',
        'requirements' => '',
        'expiry_date' => '',
    ];

    public ?int $confirmingDeleteId = null;

    public ?int $applyingForId = null;

    public string $applyMessage = '';

    protected function rules(): array
    {
        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string'],
            'form.type' => ['required', Rule::enum(OpportunityType::class)],
            'form.location_text' => ['nullable', 'string', 'max:255'],
            'form.location_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'form.location_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'form.requirements' => ['nullable', 'string'],
            'form.expiry_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    protected array $validationAttributes = [
        'form.title' => 'العنوان',
        'form.description' => 'الوصف',
        'form.type' => 'النوع',
        'form.location_text' => 'الموقع',
        'form.location_lat' => 'خط العرض',
        'form.location_lng' => 'خط الطول',
        'form.requirements' => 'المتطلبات',
        'form.expiry_date' => 'تاريخ الانتهاء',
    ];

    #[Computed]
    public function opportunities()
    {
        $user = auth()->user();
        $userId = $user->id;

        return Opportunity::query()
            ->with('user')
            ->withCount('applications')
            ->withExists(['applications as user_applied' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $userId))
            ->when($this->filterType, fn ($q) => $q->where('type', $this->filterType))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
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
        $opp = Opportunity::findOrFail($id);
        $this->editingId = $opp->id;
        $this->form = [
            'title' => $opp->title,
            'description' => $opp->description,
            'type' => $opp->type->value,
            'location_text' => $opp->location_text ?? '',
            'location_lat' => (string) ($opp->location_lat ?? ''),
            'location_lng' => (string) ($opp->location_lng ?? ''),
            'requirements' => $opp->requirements ?? '',
            'expiry_date' => $opp->expiry_date?->format('Y-m-d') ?? '',
        ];
        $this->showFormModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $opp = Opportunity::findOrFail($this->editingId);
            $opp->update([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'type' => $this->form['type'],
                'location_text' => $this->form['location_text'] ?: null,
                'location_lat' => $this->form['location_lat'] ?: null,
                'location_lng' => $this->form['location_lng'] ?: null,
                'requirements' => $this->form['requirements'] ?: null,
                'expiry_date' => $this->form['expiry_date'] ?: null,
            ]);

            ActivityLog::log(ActivityType::OpportunityCreated, $opp, 'Opportunity updated: '.$opp->title);
        } else {
            $opp = auth()->user()->opportunities()->create([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'type' => $this->form['type'],
                'location_text' => $this->form['location_text'] ?: null,
                'location_lat' => $this->form['location_lat'] ?: null,
                'location_lng' => $this->form['location_lng'] ?: null,
                'requirements' => $this->form['requirements'] ?: null,
                'expiry_date' => $this->form['expiry_date'] ?: null,
                'status' => OpportunityStatus::Active,
            ]);

            ActivityLog::log(ActivityType::OpportunityCreated, $opp, 'New opportunity posted: '.$opp->title);

            $admins = User::where('role', Role::Admin)->pluck('id');
            foreach ($admins as $adminId) {
                Notification::send($adminId, [
                    'from_user_id' => auth()->id(),
                    'type' => 'opportunity_created',
                    'title' => 'فرصة جديدة',
                    'body' => 'تم نشر فرصة جديدة: '.$opp->title,
                    'entity_type' => 'Opportunity',
                    'entity_id' => $opp->id,
                ]);
            }
        }

        $this->showFormModal = false;
        $this->resetForm();
        $this->resetPage();
    }

    public function closeOpportunity(int $id)
    {
        $opp = Opportunity::findOrFail($id);
        $opp->update(['status' => OpportunityStatus::Closed]);

        ActivityLog::log(ActivityType::OpportunityClosed, $opp, 'Opportunity closed: '.$opp->title);
    }

    public function confirmDelete(int $id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        $opp = Opportunity::findOrFail($this->confirmingDeleteId);
        $opp->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'type' => ActivityType::OpportunityClosed,
            'entity_type' => 'Opportunity',
            'entity_id' => $opp->id,
            'description' => 'Opportunity deleted: '.$opp->title,
        ]);

        $admins = User::where('role', Role::Admin)->pluck('id');
        foreach ($admins as $adminId) {
            Notification::send($adminId, [
                'from_user_id' => auth()->id(),
                'type' => 'opportunity_deleted',
                'title' => 'حذف فرصة',
                'body' => 'تم حذف الفرصة: '.$opp->title,
                'entity_type' => 'Opportunity',
                'entity_id' => $opp->id,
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

    public function openApply(int $id)
    {
        $this->applyingForId = $id;
        $this->applyMessage = '';
        $this->resetErrorBag();
    }

    public function closeApply()
    {
        $this->applyingForId = null;
        $this->applyMessage = '';
        $this->resetErrorBag();
    }

    public function apply()
    {
        $this->validate([
            'applyMessage' => ['nullable', 'string', 'max:1000'],
        ]);

        $opp = Opportunity::findOrFail($this->applyingForId);

        if ($opp->applications()->where('user_id', auth()->id())->exists()) {
            session()->flash('error', 'لقد تقدمت لهذه الفرصة بالفعل.');
            $this->closeApply();
            return;
        }

        $opp->applications()->create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'message' => $this->applyMessage ?: null,
        ]);

        ActivityLog::log(ActivityType::OpportunityCreated, $opp, 'New application for opportunity: '.$opp->title);

        Notification::send($opp->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'application_submitted',
            'title' => 'تقديم على فرصة',
            'body' => 'تم تقديم طلب جديد على فرصتك: '.$opp->title,
            'entity_type' => 'Opportunity',
            'entity_id' => $opp->id,
        ]);

        session()->flash('success', 'تم التقديم على الفرصة بنجاح.');
        $this->closeApply();
    }

    public function updatedFilterType()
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
            'type' => '',
            'location_text' => '',
            'location_lat' => '',
            'location_lng' => '',
            'requirements' => '',
            'expiry_date' => '',
        ];
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.opportunities-manager')
            ->layout('layouts.dashboard', ['heading' => 'الفرص']);
    }
}
