<?php

namespace App\Livewire;

use App\Enums\OpportunityStatus;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use Livewire\Component;

class AdminOpportunityDetail extends Component
{
    public Opportunity $opportunity;

    public function mount(Opportunity $opportunity): void
    {
        $this->opportunity = $opportunity->load('user');
    }

    public function acceptApplication(int $applicationId)
    {
        $app = OpportunityApplication::findOrFail($applicationId);
        $app->update(['status' => 'accepted']);

        Notification::send($app->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'application_status',
            'title' => 'تم قبول طلبك',
            'body' => 'تم قبول طلبك في فرصة: '.$this->opportunity->title,
            'entity_type' => 'opportunity',
            'entity_id' => $this->opportunity->id,
        ]);

        session()->flash('success', 'تم قبول المتقدم.');
    }

    public function rejectApplication(int $applicationId)
    {
        $app = OpportunityApplication::findOrFail($applicationId);
        $app->update(['status' => 'rejected']);

        Notification::send($app->user_id, [
            'from_user_id' => auth()->id(),
            'type' => 'application_status',
            'title' => 'تم رفض طلبك',
            'body' => 'نأسف، تم رفض طلبك في فرصة: '.$this->opportunity->title,
            'entity_type' => 'opportunity',
            'entity_id' => $this->opportunity->id,
        ]);

        session()->flash('success', 'تم رفض المتقدم.');
    }

    public function closeOpportunity()
    {
        $this->opportunity->update(['status' => OpportunityStatus::Closed]);
        session()->flash('success', 'تم إغلاق الفرصة.');
    }

    public function render()
    {
        $opp = $this->opportunity;

        $applications = OpportunityApplication::with('user')
            ->where('opportunity_id', $opp->id)
            ->latest()
            ->get();

        $activityLogs = ActivityLog::where('entity_type', 'Opportunity')
            ->where('entity_id', $opp->id)
            ->latest()
            ->take(50)
            ->get();

        return view('livewire.admin-opportunity-detail', compact('opp', 'applications', 'activityLogs'))
            ->layout('layouts.dashboard', ['heading' => $opp->title]);
    }
}
