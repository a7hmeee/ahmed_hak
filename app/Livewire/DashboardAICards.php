<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class DashboardAICards extends Component
{
    public array $cards = [];
    public bool $hasData = false;
    public bool $loading = true;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(): void
    {
        $this->refresh();
    }

    public function refresh(): void
    {
        $this->loading = true;

        try {
            $this->ai->refreshCache();
            $this->cards = $this->ai->dashboardCards();
            $this->hasData = !empty($this->cards);
        } catch (\Throwable $e) {
            report($e);
            Log::error('Dashboard AI Cards: refresh failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->cards = [];
            $this->hasData = false;
        }

        $this->loading = false;
    }

    public function render()
    {
        return view('livewire.dashboard-ai-cards');
    }
}
