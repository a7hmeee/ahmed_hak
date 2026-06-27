<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class SmartAlerts extends Component
{
    public array $alerts = [];
    public int $alertCount = 0;
    public int $criticalCount = 0;
    public bool $hasData = false;
    public bool $loading = true;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(): void
    {
        $this->loadAlerts();
    }

    public function loadAlerts(): void
    {
        $this->loading = true;

        try {
            $result = $this->ai->alerts();
            $this->alerts = $result['alerts'];
            $this->alertCount = $result['count'];
            $this->criticalCount = $result['critical_count'];
            $this->hasData = $this->alertCount > 0;
        } catch (\Throwable $e) {
            report($e);
            Log::error('Smart Alerts: load failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->hasData = false;
        }

        $this->loading = false;
    }

    public function refresh(): void
    {
        try {
            $this->ai->refreshCache();
        } catch (\Throwable $e) {
            report($e);
            Log::error('Smart Alerts: refresh cache failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }
        $this->loadAlerts();
    }

    public function render()
    {
        return view('livewire.smart-alerts');
    }
}
