<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class DailyBriefing extends Component
{
    public string $period = 'morning';
    public array $briefing = [];
    public bool $hasData = false;
    public bool $loading = true;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(string $period = 'morning'): void
    {
        $this->period = $period;
        $this->loadBriefing();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
        $this->loadBriefing();
    }

    public function loadBriefing(): void
    {
        $this->loading = true;

        try {
            $this->briefing = match($this->period) {
                'morning' => $this->ai->summaries->morning(),
                'evening' => $this->ai->summaries->evening(),
                'weekly' => $this->ai->summaries->weekly(),
                'monthly' => $this->ai->summaries->monthly(),
                default => $this->ai->summaries->morning(),
            };
            $this->hasData = true;
        } catch (\Throwable $e) {
            report($e);
            Log::error('Daily Briefing: load failed', [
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
        try {
            $this->ai->summaries->refresh();
        } catch (\Throwable $e) {
            report($e);
            Log::error('Daily Briefing: refresh failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }
        $this->loadBriefing();
    }

    public function render()
    {
        return view('livewire.daily-briefing');
    }
}
