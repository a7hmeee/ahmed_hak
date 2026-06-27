<?php

namespace App\Services\AI;

class RuleEngine
{
    private array $rules = [];
    private array $evaluated = [];

    public function __construct()
    {
        $this->registerBuiltInRules();
    }

    public function register(string $name, callable $condition, string $consequence, int $priority = 0): void
    {
        $this->rules[] = compact('name', 'condition', 'consequence', 'priority');
    }

    public function evaluate(array $context): array
    {
        $this->evaluated = [];
        $sorted = collect($this->rules)->sortByDesc('priority');

        foreach ($sorted as $rule) {
            try {
                $result = ($rule['condition'])($context);
                if ($result === true || (is_array($result) && ($result['triggered'] ?? false))) {
                    $this->evaluated[] = [
                        'rule' => $rule['name'],
                        'consequence' => is_array($result) ? ($result['message'] ?? $rule['consequence']) : $rule['consequence'],
                        'priority' => $rule['priority'],
                        'triggered' => true,
                    ];
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return $this->evaluated;
    }

    public function getTriggered(): array
    {
        return $this->evaluated;
    }

    public function hasTriggered(string $ruleName): bool
    {
        return collect($this->evaluated)->first(fn ($r) => $r['rule'] === $ruleName) !== null;
    }

    private function registerBuiltInRules(): void
    {
        $this->register('high_critical_ratio', function (array $ctx) {
            $total = ($ctx['open_requests'] ?? 0);
            $critical = ($ctx['critical_requests'] ?? 0);
            return $total > 0 && ($critical / $total) > 0.3
                ? ['triggered' => true, 'message' => 'High ratio of critical requests']
                : false;
        }, 'Escalate critical request handling', 100);

        $this->register('no_providers_category', function (array $ctx) {
            return !empty($ctx['overloaded_categories'])
                ? ['triggered' => true, 'message' => 'Categories without providers: '.implode(', ', $ctx['overloaded_categories'])]
                : false;
        }, 'Recruit providers for underserved categories', 90);

        $this->register('low_resolution_rate', function (array $ctx) {
            return ($ctx['resolution_rate'] ?? 100) < 40
                ? ['triggered' => true, 'message' => 'Resolution rate below 40%']
                : false;
        }, 'Investigate resolution process bottlenecks', 80);

        $this->register('service_gap', function (array $ctx) {
            $svc = ($ctx['service_count'] ?? 0);
            $req = ($ctx['request_count'] ?? 0);
            return $req > 0 && $svc === 0
                ? ['triggered' => true, 'message' => 'No active services available']
                : false;
        }, 'Urgently onboard service providers', 70);

        $this->register('low_activity', function (array $ctx) {
            return ($ctx['recent_activity'] ?? 10) < 3
                ? ['triggered' => true, 'message' => 'Very low community activity in last 24h']
                : false;
        }, 'Encourage community engagement', 50);

        $this->register('high_event_participation', function (array $ctx) {
            return ($ctx['upcoming_events'] ?? 0) > 5
                ? ['triggered' => true, 'message' => 'High number of upcoming events']
                : false;
        }, 'Promote upcoming events to maximize attendance', 40);

        $this->register('opportunity_shortage', function (array $ctx) {
            return ($ctx['active_opportunities'] ?? 5) < 3
                ? ['triggered' => true, 'message' => 'Few active opportunities available']
                : false;
        }, 'Encourage posting more opportunities', 30);
    }

    public function rules(): array
    {
        return $this->rules;
    }
}
