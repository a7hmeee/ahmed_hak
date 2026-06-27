<?php

namespace App\Livewire;

use App\Models\Notification;
use Livewire\Component;

class NotificationDropdown extends Component
{
    public bool $open = false;
    public int $unreadCount = 0;
    public $notifications;

    protected $listeners = ['notification-updated' => 'refresh'];

    public function mount(): void
    {
        $this->refresh();
    }

    public function refresh(): void
    {
        $userId = auth()->id();
        $this->unreadCount = Notification::where('user_id', $userId)->unread()->count();
        $this->notifications = Notification::with('fromUser')
            ->where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();
    }

    public function toggle()
    {
        $this->open = !$this->open;
        if ($this->open) $this->refresh();
    }

    public function markAsRead(int $id)
    {
        Notification::findOrFail($id)->markAsRead();
        $this->refresh();
        $this->dispatch('notification-updated');
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        $this->refresh();
        $this->dispatch('notification-updated');
    }

    public function render()
    {
        return view('livewire.notification-dropdown');
    }
}
