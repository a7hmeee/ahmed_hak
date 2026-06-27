<?php

namespace App\Livewire;

use App\Enums\Role;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class AdminUsers extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterRole = '';
    public int $confirmingDeleteId = 0;

    protected function users()
    {
        return User::withCount(['services', 'requests', 'opportunityApplications', 'eventRegistrations'])
            ->when($this->search, fn($q) => $q->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%");
            }))
            ->when($this->filterRole, fn($q) => $q->where('role', $this->filterRole))
            ->latest()
            ->paginate(20);
    }

    public function toggleActive(int $id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) return;
        $status = $user->is_active ? 'تعطيل' : 'تفعيل';
        $user->update(['is_active' => !$user->is_active]);
        session()->flash('success', "تم {$status} حساب المستخدم.");
    }

    public function changeRole(int $id, string $role)
    {
        Validator::make(['role' => $role], [
            'role' => ['required', Rule::enum(Role::class)],
        ], ['role' => 'الدور'])->validate();

        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) return;
        $user->update(['role' => $role]);
        session()->flash('success', 'تم تغيير دور المستخدم.');
    }

    public function confirmDelete(int $id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function delete()
    {
        $user = User::find($this->confirmingDeleteId);
        if (!$user || $user->id === auth()->id()) return;
        $user->services()->delete();
        $user->requests()->delete();
        $user->opportunities()->delete();
        $user->events()->delete();
        $user->delete();
        $this->confirmingDeleteId = 0;
        session()->flash('success', 'تم حذف المستخدم.');
    }

    public function cancelDelete()
    {
        $this->confirmingDeleteId = 0;
    }

    public function render()
    {
        return view('livewire.admin-users', [
            'users' => $this->users(),
        ])->layout('layouts.dashboard', ['heading' => 'إدارة المستخدمين']);
    }
}
