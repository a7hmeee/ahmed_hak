<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Models\ActivityLog;
use App\Models\User;
use Livewire\Component;

class AdminUserProfile extends Component
{
    public User $user;
    public string $tab = 'overview';
    public string $editName = '';
    public string $editEmail = '';
    public string $editPhone = '';
    public string $editAddress = '';
    public string $editBio = '';
    public bool $showEditModal = false;

    public function mount(User $user): void
    {
        $this->user = $user->load([
            'services.ratings',
            'requests.volunteers',
            'opportunities',
            'events',
            'opportunityApplications.opportunity',
            'eventRegistrations.event',
            'serviceRatings.service',
            'requestVolunteers.request',
        ]);
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editPhone = $user->phone ?? '';
        $this->editAddress = $user->address_text ?? '';
        $this->editBio = $user->bio ?? '';
    }

    public function openEdit()
    {
        $this->showEditModal = true;
    }

    public function saveEdit()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editEmail' => 'required|email|unique:users,email,'.$this->user->id,
            'editPhone' => 'nullable|string|max:20',
        ]);

        $this->user->update([
            'name' => $this->editName,
            'email' => $this->editEmail,
            'phone' => $this->editPhone ?: null,
            'address_text' => $this->editAddress ?: null,
            'bio' => $this->editBio ?: null,
        ]);

        $this->showEditModal = false;
        session()->flash('success', 'تم تحديث بيانات المستخدم.');
    }

    public function toggleActive()
    {
        if ($this->user->id === auth()->id()) return;
        $status = $this->user->email_verified_at ? 'deactivated' : 'reactivated';
        $this->user->update(['email_verified_at' => $this->user->email_verified_at ? null : now()]);
        session()->flash('success', "تم {$status} حساب المستخدم.");
    }

    public function changeRole(string $role)
    {
        if ($this->user->id === auth()->id()) return;
        $this->user->update(['role' => $role]);
        session()->flash('success', 'تم تغيير دور المستخدم.');
    }

    public function deleteUser()
    {
        if ($this->user->id === auth()->id()) return;
        $this->user->services()->delete();
        $this->user->requests()->delete();
        $this->user->opportunities()->delete();
        $this->user->events()->delete();
        $this->user->delete();
        redirect()->route('admin.users')->with('success', 'تم حذف المستخدم.');
    }

    public function render()
    {
        $user = $this->user;

        $services = $user->services()->withCount('requests')->withAvg('ratings', 'rating')->latest()->get();
        $requests = $user->requests()->latest()->get();
        $volunteeredRequests = $user->requestVolunteers()->with('request')->latest()->get();
        $opportunities = $user->opportunities()->latest()->get();
        $opportunityApps = $user->opportunityApplications()->with('opportunity')->latest()->get();
        $events = $user->events()->latest()->get();
        $eventRegs = $user->eventRegistrations()->with('event')->latest()->get();
        $ratingsGiven = $user->serviceRatings()->with('service')->latest()->get();
        $serviceIds = $user->services()->pluck('id');
        $ratingsReceived = \App\Models\ServiceRating::with('user')->whereIn('service_id', $serviceIds)->latest()->get();
        $notifications = \App\Models\Notification::with('fromUser')->where('user_id', $user->id)->latest()->take(50)->get();
        $activityLogs = ActivityLog::where('user_id', $user->id)->latest()->take(50)->get();

        $avgRatingReceived = $ratingsReceived->avg('rating');

        return view('livewire.admin-user-profile', compact(
            'services', 'requests', 'volunteeredRequests', 'opportunities', 'opportunityApps',
            'events', 'eventRegs', 'ratingsGiven', 'ratingsReceived', 'avgRatingReceived',
            'notifications', 'activityLogs'
        ))->layout('layouts.dashboard', ['heading' => 'الملف الإداري: '.$user->name]);
    }
}
