<?php

namespace App\Livewire;

use App\Enums\ActivityType;
use App\Enums\RequestStatus;
use App\Enums\UrgencyLevel;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Request;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ServiceDetail extends Component
{
    public Service $service;

    public bool $showRequestForm = false;

    public string $requestTitle = '';

    public string $requestDescription = '';

    public string $requestUrgency = 'medium';

    public string $requestContactPhone = '';

    public function mount(Service $service): void
    {
        $this->service = $service->loadCount('ratings')->loadAvg('ratings', 'rating');
    }

    public function openRequestForm()
    {
        $this->resetRequestForm();
        $this->showRequestForm = true;
    }

    public function closeRequestForm()
    {
        $this->showRequestForm = false;
        $this->resetRequestForm();
    }

    public function submitRequest()
    {
        $this->validate([
            'requestTitle' => ['required', 'string', 'max:255'],
            'requestDescription' => ['required', 'string'],
            'requestUrgency' => ['required', Rule::enum(UrgencyLevel::class)],
            'requestContactPhone' => ['nullable', 'string', 'max:20'],
        ]);

        $request = auth()->user()->requests()->create([
            'service_id' => $this->service->id,
            'title' => $this->requestTitle,
            'description' => $this->requestDescription,
            'category' => $this->service->category->value,
            'urgency_level' => $this->requestUrgency,
            'location_lat' => $this->service->location_lat,
            'location_lng' => $this->service->location_lng,
            'contact_phone' => $this->requestContactPhone ?: null,
            'status' => RequestStatus::Open,
        ]);

        ActivityLog::log(ActivityType::RequestCreated, $request, 'طلب خدمة جديد: '.$this->requestTitle.' من '.$this->service->title);

        if ($this->service->user_id !== auth()->id()) {
            Notification::send($this->service->user_id, [
                'from_user_id' => auth()->id(),
                'type' => 'service_request',
                'title' => 'طلب خدمة جديد',
                'body' => 'قام '.auth()->user()->name.' بطلب خدمتك: '.$this->service->title,
                'entity_type' => 'request',
                'entity_id' => $request->id,
            ]);
        }

        session()->flash('success', 'تم إرسال طلبك بنجاح. سيظهر في ملفك الشخصي وسيتم إشعار مقدم الخدمة.');
        $this->closeRequestForm();
    }

    private function resetRequestForm(): void
    {
        $this->requestTitle = '';
        $this->requestDescription = '';
        $this->requestUrgency = 'medium';
        $this->requestContactPhone = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.service-detail')
            ->layout('layouts.public');
    }
}
