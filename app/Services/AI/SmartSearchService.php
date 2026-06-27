<?php

namespace App\Services\AI;

use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Request;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class SmartSearchService
{
    private const MAX_RESULTS = 20;
    private const RELEVANCE_CUTOFF = 0.15;

    public function __construct(
        private QueryInterpreterService $interpreter,
        private ContextBuilder $context
    ) {}

    public function search(string $query, ?array $filters = []): array
    {
        $interpreted = $this->interpreter->interpret($query);
        $filters = array_merge($interpreted['filters'], $filters ?? []);

        $results = collect();

        if ($this->shouldSearch('service', $interpreted)) {
            $results = $results->merge($this->searchServices($query, $interpreted, $filters));
        }
        if ($this->shouldSearch('request', $interpreted)) {
            $results = $results->merge($this->searchRequests($query, $interpreted, $filters));
        }
        if ($this->shouldSearch('opportunity', $interpreted)) {
            $results = $results->merge($this->searchOpportunities($query, $interpreted, $filters));
        }
        if ($this->shouldSearch('event', $interpreted)) {
            $results = $results->merge($this->searchEvents($query, $interpreted, $filters));
        }

        return $results
            ->sortByDesc('relevance')
            ->values()
            ->take(self::MAX_RESULTS)
            ->toArray();
    }

    private function shouldSearch(string $type, array $interpreted): bool
    {
        if (empty($interpreted['entity_types'])) return true;
        return in_array($type, $interpreted['entity_types'], true);
    }

    private function searchServices(string $query, array $interpreted, array $filters): Collection
    {
        $lower = Str::lower($query);
        $results = Service::with('user')
            ->where(function ($q) use ($lower) {
                $q->where('title', 'like', "%{$lower}%")
                  ->orWhere('description', 'like', "%{$lower}%");
            })
            ->get()
            ->map(fn ($s) => $this->formatResult($s, 'service', $lower, $interpreted));

        return $this->applyFilters($results, $filters);
    }

    private function searchRequests(string $query, array $interpreted, array $filters): Collection
    {
        $lower = Str::lower($query);
        $results = Request::with('user')
            ->where(function ($q) use ($lower) {
                $q->where('title', 'like', "%{$lower}%")
                  ->orWhere('description', 'like', "%{$lower}%");
            })
            ->get()
            ->map(fn ($r) => $this->formatResult($r, 'request', $lower, $interpreted));

        return $this->applyFilters($results, $filters);
    }

    private function searchOpportunities(string $query, array $interpreted, array $filters): Collection
    {
        $lower = Str::lower($query);
        $results = Opportunity::with('user')
            ->where(function ($q) use ($lower) {
                $q->where('title', 'like', "%{$lower}%")
                  ->orWhere('description', 'like', "%{$lower}%")
                  ->orWhere('requirements', 'like', "%{$lower}%");
            })
            ->get()
            ->map(fn ($o) => $this->formatResult($o, 'opportunity', $lower, $interpreted));

        return $this->applyFilters($results, $filters);
    }

    private function searchEvents(string $query, array $interpreted, array $filters): Collection
    {
        $lower = Str::lower($query);
        $results = Event::with('user')
            ->where(function ($q) use ($lower) {
                $q->where('title', 'like', "%{$lower}%")
                  ->orWhere('description', 'like', "%{$lower}%");
            })
            ->get()
            ->map(fn ($e) => $this->formatResult($e, 'event', $lower, $interpreted));

        return $this->applyFilters($results, $filters);
    }

    private function formatResult($entity, string $type, string $query, array $interpreted): array
    {
        $title = $entity->title;
        $description = $entity->description ?? '';

        $relevance = $this->calculateRelevance($title, $description, $query, $interpreted);

        $data = [
            'type' => $type,
            'id' => $entity->id,
            'title' => $title,
            'description' => Str::limit(strip_tags($description), 120),
            'relevance' => $relevance,
            'url' => $this->urlFor($type, $entity),
            'created_at' => $entity->created_at?->diffForHumans(),
        ];

        if ($entity->relationLoaded('user') && $entity->user) {
            $data['user'] = $entity->user->name;
        }

        if ($type === 'service' && isset($entity->category)) {
            $data['category'] = $entity->category instanceof \App\Enums\Category ? $entity->category->label() : (is_string($entity->category) ? $entity->category : '');
            $data['status'] = $entity->availability_status instanceof \App\Enums\ServiceStatus ? $entity->availability_status->label() : (is_string($entity->availability_status) ? $entity->availability_status : '');
        }

        if ($type === 'request' && isset($entity->urgency_level)) {
            $data['urgency'] = $entity->urgency_level instanceof \App\Enums\UrgencyLevel ? $entity->urgency_level->label() : (is_string($entity->urgency_level) ? $entity->urgency_level : '');
        }

        if ($type === 'opportunity' && isset($entity->type)) {
            $data['opportunity_type'] = $entity->type instanceof \App\Enums\OpportunityType ? $entity->type->label() : (is_string($entity->type) ? $entity->type : '');
        }

        if ($type === 'event' && isset($entity->event_date)) {
            $data['event_date'] = $entity->event_date?->format('M j, Y');
        }

        return $data;
    }

    private function calculateRelevance(string $title, string $description, string $query, array $interpreted): float
    {
        $lower = Str::lower($title.' '.$description);
        $queryLower = Str::lower($query);
        $score = 0.0;

        if (Str::contains($lower, $queryLower)) {
            $score += 0.5;
        }

        if (Str::startsWith(Str::lower($title), $queryLower)) {
            $score += 0.3;
        }

        $queryWords = array_unique(explode(' ', $queryLower));
        $textWords = array_unique(explode(' ', $lower));
        $wordMatches = array_intersect($queryWords, $textWords);
        $score += count($wordMatches) * 0.1;

        if (!empty($interpreted['categories'])) {
            foreach ($interpreted['categories'] as $cat) {
                if (Str::contains($lower, $cat)) {
                    $score += 0.2;
                }
            }
        }

        if (!empty($interpreted['filters']['urgency'])) {
            foreach ($interpreted['filters']['urgency'] as $u) {
                if (Str::contains($lower, $u)) {
                    $score += 0.15;
                }
            }
        }

        return min(round($score, 4), 1.0);
    }

    private function applyFilters(Collection $results, array $filters): Collection
    {
        return $results->filter(function ($r) use ($filters) {
            if (($filters['status'] ?? null) && ($r['status'] ?? '') !== $filters['status']) {
                return false;
            }
            if (!empty($filters['radius_km']) && empty($r['location_lat'])) {
                return false;
            }
            return $r['relevance'] >= self::RELEVANCE_CUTOFF;
        });
    }

    private function urlFor(string $type, $entity): string
    {
        return match ($type) {
            'service' => route('services'),
            'request' => route('requests'),
            'opportunity' => route('opportunities'),
            'event' => route('events'),
            default => '#',
        };
    }
}
