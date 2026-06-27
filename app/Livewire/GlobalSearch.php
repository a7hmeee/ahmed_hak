<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Request as RequestModel;
use App\Models\Service;
use App\Models\User;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';
    public bool $open = false;
    public array $results = [];
    public int $totalCount = 0;

    public function updatedQuery(): void
    {
        $this->search();
    }

    public function search(): void
    {
        $q = trim($this->query);
        if (strlen($q) < 2) {
            $this->results = [];
            $this->totalCount = 0;
            return;
        }

        $like = "%{$q}%";

        $users = User::where('name', 'like', $like)->orWhere('email', 'like', $like)->take(5)->get()
            ->map(fn($u) => ['type' => 'user', 'label' => 'مستخدم', 'title' => $u->name, 'subtitle' => $u->email, 'url' => auth()->user()?->isAdmin() ? route('admin.users.profile', $u) : '#', 'icon' => 'user']);

        $services = Service::with('user')->where('title', 'like', $like)->take(5)->get()
            ->map(fn($s) => ['type' => 'service', 'label' => 'خدمة', 'title' => $s->title, 'subtitle' => $s->user?->name ?? '', 'url' => route('services.manage', $s), 'icon' => 'service']);

        $requests = RequestModel::with('user')->where('title', 'like', $like)->take(5)->get()
            ->map(fn($r) => ['type' => 'request', 'label' => 'طلب', 'title' => $r->title, 'subtitle' => $r->user?->name ?? '', 'url' => route('requests.manage', $r), 'icon' => 'request']);

        $opportunities = Opportunity::with('user')->where('title', 'like', $like)->take(5)->get()
            ->map(fn($o) => ['type' => 'opportunity', 'label' => 'فرصة', 'title' => $o->title, 'subtitle' => $o->user?->name ?? '', 'url' => route('opportunities.manage', $o), 'icon' => 'opportunity']);

        $events = Event::with('user')->where('title', 'like', $like)->take(5)->get()
            ->map(fn($e) => ['type' => 'event', 'label' => 'فعالية', 'title' => $e->title, 'subtitle' => $e->event_date?->format('M j, Y') ?? '', 'url' => route('events.manage', $e), 'icon' => 'event']);

        $this->results = array_merge(
            $users->toArray(), $services->toArray(), $requests->toArray(),
            $opportunities->toArray(), $events->toArray()
        );
        $this->totalCount = count($this->results);
        $this->open = true;
    }

    public function close()
    {
        $this->open = false;
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
