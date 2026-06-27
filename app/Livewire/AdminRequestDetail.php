<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Request;
use App\Models\RequestVolunteer;
use Livewire\Component;

class AdminRequestDetail extends Component
{
    public Request $request;

    public function mount(Request $request): void
    {
        $this->request = $request->load('user', 'service');
    }

    public function render()
    {
        $req = $this->request;

        $volunteers = RequestVolunteer::with('user')
            ->where('request_id', $req->id)
            ->latest()
            ->get();

        $activityLogs = ActivityLog::where('entity_type', 'Request')
            ->where('entity_id', $req->id)
            ->latest()
            ->take(50)
            ->get();

        return view('livewire.admin-request-detail', compact('req', 'volunteers', 'activityLogs'))
            ->layout('layouts.dashboard', ['heading' => $req->title]);
    }
}
