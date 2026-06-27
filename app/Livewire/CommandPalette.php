<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CommandPalette extends Component
{
    public bool $open = false;
    public string $search = '';
    public array $commands = [];
    public array $filteredCommands = [];
    public int $selectedIndex = 0;

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(): void
    {
        try {
            $this->commands = $this->ai->commands();
        } catch (\Throwable $e) {
            report($e);
            Log::error('Command Palette: mount failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $this->commands = [];
        }
        $this->filteredCommands = $this->commands;
    }

    public function toggle(): void
    {
        $this->open = !$this->open;
        if ($this->open) {
            $this->search = '';
            $this->filteredCommands = $this->commands;
            $this->selectedIndex = 0;
            $this->dispatch('focus-search');
        }
    }

    public function updatedSearch(): void
    {
        $q = mb_strtolower($this->search);
        $this->filteredCommands = array_filter($this->commands, function ($cmd) use ($q) {
            return mb_str_contains(mb_strtolower($cmd['label']), $q)
                || mb_str_contains(mb_strtolower($cmd['description'] ?? ''), $q);
        });
        $this->filteredCommands = array_values($this->filteredCommands);
        $this->selectedIndex = 0;
    }

    public function execute(string $commandId): void
    {
        $cmd = collect($this->commands)->firstWhere('id', $commandId);
        if (!$cmd) return;

        if ($cmd['route']) {
            $this->redirect(route($cmd['route']), true);
        }

        $this->open = false;
        $this->dispatch('command-executed', ['command' => $commandId]);
    }

    public function moveUp(): void
    {
        if ($this->selectedIndex > 0) {
            $this->selectedIndex--;
        }
    }

    public function moveDown(): void
    {
        if ($this->selectedIndex < count($this->filteredCommands) - 1) {
            $this->selectedIndex++;
        }
    }

    public function selectCurrent(): void
    {
        if (isset($this->filteredCommands[$this->selectedIndex])) {
            $this->execute($this->filteredCommands[$this->selectedIndex]['id']);
        }
    }

    public function render()
    {
        return view('livewire.command-palette');
    }
}
