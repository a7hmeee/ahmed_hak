<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\Category;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Request;
use App\Models\Service;
use App\Models\ServiceRating;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ServicesManager extends Component
{
    use WithPagination;

    #[Url(as: 's')]
    public string $search = '';

    #[Url(as: 'c')]
    public string $filterCategory = '';

    #[Url(as: 'a')]
    public string $filterAvailability = '';

    #[Url(as: 'v')]
    public string $filterVerification = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public array $form = [
        'title' => '',
        'description' => '',
        'category' => '',
        'location_lat' => '',
        'location_lng' => '',
        'contact_phone' => '',
        'availability_status' => 'active',
        'verification_status' => 'pending',
    ];

    public ?int $confirmingDeleteId = null;

    public ?int $ratingForId = null;

    public int $ratingValue = 5;

    public string $ratingReview = '';

    protected function rules(): array
    {
        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.description' => ['required', 'string'],
            'form.category' => ['required', Rule::enum(Category::class)],
            'form.location_lat' => ['required', 'numeric', 'between:-90,90'],
            'form.location_lng' => ['required', 'numeric', 'between:-180,180'],
            'form.contact_phone' => ['nullable', 'string', 'max:20'],
            'form.availability_status' => ['required', Rule::enum(ServiceStatus::class)],
            'form.verification_status' => ['required', Rule::enum(VerificationStatus::class)],
        ];
    }

    protected array $validationAttributes = [
        'form.title' => 'العنوان',
        'form.description' => 'الوصف',
        'form.category' => 'الفئة',
        'form.location_lat' => 'خط العرض',
        'form.location_lng' => 'خط الطول',
        'form.contact_phone' => 'رقم الاتصال',
        'form.availability_status' => 'حالة التوفّر',
        'form.verification_status' => 'حالة التحقق',
    ];

    #[Computed]
    public function services()
    {
        $user = auth()->user();
        $userId = $user->id;

        return Service::query()
            ->with('user')
            ->withCount(['ratings', 'requests'])
            ->withAvg('ratings', 'rating')
            ->withExists(['ratings as user_rated' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->withExists(['requests as user_completed_request' => function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('status', RequestStatus::Resolved);
            }])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $userId))
            ->when($this->search, fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->filterCategory, fn ($q) => $q->where('category', $this->filterCategory))
            ->when($this->filterAvailability, fn ($q) => $q->where('availability_status', $this->filterAvailability))
            ->when($this->filterVerification, fn ($q) => $q->where('verification_status', $this->filterVerification))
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
        $service = Service::findOrFail($id);
        $this->editingId = $service->id;
        $this->form = [
            'title' => $service->title,
            'description' => $service->description,
            'category' => $service->category->value,
            'location_lat' => (string) $service->location_lat,
            'location_lng' => (string) $service->location_lng,
            'contact_phone' => $service->contact_phone ?? '',
            'availability_status' => $service->availability_status->value,
            'verification_status' => $service->verification_status->value,
        ];
        $this->showFormModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $service = Service::findOrFail($this->editingId);
            $service->update([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'category' => $this->form['category'],
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'contact_phone' => $this->form['contact_phone'] ?: null,
                'availability_status' => $this->form['availability_status'],
                'verification_status' => $this->form['verification_status'],
            ]);

            ActivityLog::log(ActivityType::ServiceUpdated, $service, 'Service updated: '.$service->title);
        } else {
            $service = auth()->user()->services()->create([
                'title' => $this->form['title'],
                'description' => $this->form['description'],
                'category' => $this->form['category'],
                'location_lat' => $this->form['location_lat'],
                'location_lng' => $this->form['location_lng'],
                'contact_phone' => $this->form['contact_phone'] ?: null,
                'availability_status' => $this->form['availability_status'],
                'verification_status' => $this->form['verification_status'],
            ]);

            ActivityLog::log(ActivityType::ServiceCreated, $service, 'New service added: '.$service->title);

            $admins = User::where('role', Role::Admin)->pluck('id');
            foreach ($admins as $adminId) {
                Notification::send($adminId, [
                    'from_user_id' => auth()->id(),
                    'type' => 'service_created',
                    'title' => 'خدمة جديدة',
                    'body' => 'تم إضافة خدمة جديدة: '.$service->title,
                    'entity_type' => 'Service',
                    'entity_id' => $service->id,
                ]);
            }
        }

        $this->showFormModal = false;
        $this->resetForm();
        $this->resetPage();
    }

    public function confirmDelete(int $id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        $service = Service::findOrFail($this->confirmingDeleteId);
        $service->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'type' => ActivityType::ServiceUpdated,
            'entity_type' => 'Service',
            'entity_id' => $service->id,
            'description' => 'Service deleted: '.$service->title,
        ]);

        $admins = User::where('role', Role::Admin)->pluck('id');
        foreach ($admins as $adminId) {
            Notification::send($adminId, [
                'from_user_id' => auth()->id(),
                'type' => 'service_deleted',
                'title' => 'حذف خدمة',
                'body' => 'تم حذف الخدمة: '.$service->title,
                'entity_type' => 'Service',
                'entity_id' => $service->id,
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

    public function openRating(int $id)
    {
        $service = Service::findOrFail($id);

        $hasCompletedRequest = Request::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->where('status', RequestStatus::Resolved)
            ->exists();

        if (!$hasCompletedRequest) {
            session()->flash('error', 'لا يمكنك التقييم إلا بعد اكتمال الخدمة.');
            return;
        }

        $this->ratingForId = $id;
        $this->ratingValue = 5;
        $this->ratingReview = '';
        $this->resetErrorBag();
    }

    public function closeRating()
    {
        $this->ratingForId = null;
        $this->ratingValue = 5;
        $this->ratingReview = '';
        $this->resetErrorBag();
    }

    public function rate()
    {
        $this->validate([
            'ratingValue' => ['required', 'integer', 'min:1', 'max:5'],
            'ratingReview' => ['nullable', 'string', 'max:500'],
        ]);

        $service = Service::findOrFail($this->ratingForId);

        if ($service->ratings()->where('user_id', auth()->id())->exists()) {
            session()->flash('error', 'لقد قيمت هذه الخدمة بالفعل.');
            $this->closeRating();
            return;
        }

        $service->ratings()->create([
            'user_id' => auth()->id(),
            'rating' => $this->ratingValue,
            'review' => $this->ratingReview ?: null,
        ]);

        ActivityLog::log(ActivityType::ServiceCreated, $service, 'New rating for service: '.$service->title.' ('.$this->ratingValue.'/5)');
        session()->flash('success', 'تم تقييم الخدمة بنجاح.');
        $this->closeRating();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterCategory()
    {
        $this->resetPage();
    }

    public function updatedFilterAvailability()
    {
        $this->resetPage();
    }

    public function updatedFilterVerification()
    {
        $this->resetPage();
    }

    private function resetForm(): void
    {
        $this->form = [
            'title' => '',
            'description' => '',
            'category' => '',
            'location_lat' => '',
            'location_lng' => '',
            'contact_phone' => '',
            'availability_status' => 'active',
            'verification_status' => 'pending',
        ];
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.services-manager')
            ->layout('layouts.dashboard', ['heading' => 'الخدمات']);
    }
}
