<?php

namespace App\Livewire;

use App\Services\AI\AIManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class AICopilot extends Component
{
    public bool $open = false;
    public string $input = '';
    public array $messages = [];
    public bool $loading = false;
    public bool $showHistory = false;
    public array $suggestions = [];
    public string $activeTab = 'chat';

    private AIManager $ai;

    public function boot(AIManager $ai): void
    {
        $this->ai = $ai;
    }

    public function mount(): void
    {
        $this->suggestions = [
            'ما حالة المجتمع اليوم؟',
            'كم طلب عاجل موجود؟',
            'ما أكثر الخدمات طلباً؟',
            'ما الفعاليات القادمة؟',
            'من أكثر مزودي الخدمات نشاطاً؟',
        ];
    }

    public function toggle(): void
    {
        $this->open = !$this->open;
        if ($this->open && empty($this->messages)) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'مرحباً! أنا مساعدك الذكي. كيف يمكنني مساعدتك اليوم؟',
                'time' => now()->format('H:i'),
            ];
        }
    }

    public function send(): void
    {
        $question = trim($this->input);
        if ($question === '' || $this->loading) return;

        $this->messages[] = [
            'role' => 'user',
            'content' => $question,
            'time' => now()->format('H:i'),
        ];

        $this->input = '';
        $this->loading = true;

        try {
            $response = $this->ai->chat($question);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $response['answer'] ?? '',
                'explanation' => $response['explanation'] ?? '',
                'confidence' => $response['confidence'] ?? 80,
                'suggestions' => $response['suggestions'] ?? [],
                'time' => now()->format('H:i'),
            ];

            if (!empty($response['suggestions'])) {
                $this->suggestions = array_slice($response['suggestions'], 0, 4);
            }
        } catch (\Throwable $e) {
            report($e);
            Log::error('AI Copilot: Chat exception', [
                'question' => $question ?? '',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'عذراً، حدث خطأ أثناء معالجة سؤالك. حاول مرة أخرى.',
                'time' => now()->format('H:i'),
            ];
        }

        $this->loading = false;
    }

    public function useSuggestion(string $suggestion): void
    {
        $this->input = $suggestion;
        $this->send();
    }

    public function clearChat(): void
    {
        $this->messages = [];
        $this->suggestions = [
            'ما حالة المجتمع اليوم؟',
            'كم طلب عاجل موجود؟',
            'ما أكثر الخدمات طلباً؟',
            'ما الفعاليات القادمة؟',
        ];
    }

    public function render()
    {
        return view('livewire.ai-copilot');
    }
}
