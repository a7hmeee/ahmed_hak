<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class HealthGauge extends Component
{
    public array $health = [];
    public bool $hasData = false;
    public bool $loading = true;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(): void
    {
        $this->loadHealth();
    }

    public function loadHealth(): void
    {
        $this->loading = true;

        try {
            $this->health = $this->ai->health->assess();
            $this->hasData = true;
        } catch (\Throwable $e) {
            report($e);
            Log::error('Health Gauge: load failed', [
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
            Log::error('Health Gauge: refresh cache failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }
        $this->loadHealth();
    }

    public function render()
    {
        return view('livewire.health-gauge');
    }
}
