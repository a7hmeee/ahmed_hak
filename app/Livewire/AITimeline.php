<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class AITimeline extends Component
{
    public string $period = 'today';
    public array $timeline = [];
    public bool $hasData = false;
    public bool $loading = true;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(string $period = 'today'): void
    {
        $this->period = $period;
        $this->loadTimeline();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
        $this->loadTimeline();
    }

    public function loadTimeline(): void
    {
        $this->loading = true;

        try {
            $this->timeline = match($this->period) {
                'today' => $this->ai->timeline->today(),
                'week' => $this->ai->timeline->thisWeek(),
                'month' => $this->ai->timeline->thisMonth(),
                default => $this->ai->timeline->today(),
            };
            $this->hasData = !empty($this->timeline['events']);
        } catch (\Throwable $e) {
            report($e);
            Log::error('AI Timeline: load failed', [
                'period' => $this->period,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->hasData = false;
        }

        $this->loading = false;
    }

    public function refresh(): void
    {
        $this->loadTimeline();
    }

    public function render()
    {
        return view('livewire.ai-timeline');
    }
}
