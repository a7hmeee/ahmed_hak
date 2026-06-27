<?php

namespace App\Services\AI;

use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Request;
use App\Models\Service;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class ContextBuilder
{
    private const CACHE_PREFIX = 'ai_ctx_';
    private const CACHE_TTL = 600;

    private ?Collection $activeServices = null;
    private ?Collection $openRequests = null;
    private ?Collection $activeOpportunities = null;
    private ?Collection $scheduledEvents = null;
    private ?Collection $recentActivityLogs = null;
    private ?Collection $allProviders = null;
    private ?Collection $allUsers = null;

    private function rememberCollection(string $key, callable $callback): Collection
    {
        $cached = Cache::get($key);
        if ($cached instanceof Collection) {
            return $cached;
        }
        $value = $callback();
        Cache::put($key, $value, self::CACHE_TTL);
        return $value;
    }

    public function activeServices(): Collection
    {
        if ($this->activeServices === null) {
            $this->activeServices = $this->rememberCollection(
                self::CACHE_PREFIX.'active_services',
                fn () => Service::active()->verified()->with('user')->get()
            );
        }
        return $this->activeServices;
    }

    public function openRequests(): Collection
    {
        if ($this->openRequests === null) {
            $this->openRequests = $this->rememberCollection(
                self::CACHE_PREFIX.'open_requests',
                fn () => Request::open()->with('user')->get()
            );
        }
        return $this->openRequests;
    }

    public function allRequests(): Collection
    {
        return $this->rememberCollection(
            self::CACHE_PREFIX.'all_requests',
            fn () => Request::with('user')->get()
        );
    }

    public function activeOpportunities(): Collection
    {
        if ($this->activeOpportunities === null) {
            $this->activeOpportunities = $this->rememberCollection(
                self::CACHE_PREFIX.'active_opportunities',
                fn () => Opportunity::active()->notExpired()->with('user')->get()
            );
        }
        return $this->activeOpportunities;
    }

    public function scheduledEvents(): Collection
    {
        if ($this->scheduledEvents === null) {
            $this->scheduledEvents = $this->rememberCollection(
                self::CACHE_PREFIX.'scheduled_events',
                fn () => Event::upcoming()->with('user')->get()
            );
        }
        return $this->scheduledEvents;
    }

    public function recentActivityLogs(int $hours = 24): Collection
    {
        $key = self::CACHE_PREFIX."recent_activity_{$hours}h";
        if ($this->recentActivityLogs === null) {
            $this->recentActivityLogs = $this->rememberCollection(
                $key,
                fn () => ActivityLog::recent($hours)->with('user')->get()
            );
        }
        return $this->recentActivityLogs;
    }

    public function allProviders(): Collection
    {
        if ($this->allProviders === null) {
            $this->allProviders = $this->rememberCollection(
                self::CACHE_PREFIX.'providers',
                fn () => User::where('role', 'provider')->withCount('services')->get()
            );
        }
        return $this->allProviders;
    }

    public function allUsers(): Collection
    {
        if ($this->allUsers === null) {
            $this->allUsers = $this->rememberCollection(
                self::CACHE_PREFIX.'users',
                fn () => User::withCount(['services', 'requests', 'opportunities', 'events'])->get()
            );
        }
        return $this->allUsers;
    }

    public function requestCountByCategory(): array
    {
        return Cache::remember(self::CACHE_PREFIX.'req_by_cat', self::CACHE_TTL, function () {
            return Request::selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();
        });
    }

    public function serviceCountByCategory(): array
    {
        return Cache::remember(self::CACHE_PREFIX.'svc_by_cat', self::CACHE_TTL, function () {
            return Service::active()
                ->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();
        });
    }

    public function urgentRequests(): Collection
    {
        return $this->openRequests()->filter(fn ($r) => $r->urgency_level?->value === 'critical');
    }

    public function resolvedRequestsCount(): int
    {
        return Cache::remember(self::CACHE_PREFIX.'resolved_count', self::CACHE_TTL, function () {
            return Request::where('status', 'resolved')->count();
        });
    }

    public function categoryOverloadThreshold(int $threshold = 5): array
    {
        $counts = $this->requestCountByCategory();
        $overloaded = [];
        foreach ($counts as $category => $count) {
            if ($count >= $threshold) {
                $overloaded[$category] = $count;
            }
        }
        return $overloaded;
    }

    public function requestsOlderThanHours(int $hours): Collection
    {
        return $this->openRequests()->filter(fn ($r) => $r->created_at->diffInHours(now()) >= $hours);
    }

    public function totalEntityCounts(): array
    {
        return Cache::remember(self::CACHE_PREFIX.'totals', self::CACHE_TTL, function () {
            return [
                'services' => Service::count(),
                'active_services' => Service::active()->count(),
                'requests' => Request::count(),
                'open_requests' => Request::open()->count(),
                'resolved_requests' => Request::where('status', 'resolved')->count(),
                'opportunities' => Opportunity::count(),
                'active_opportunities' => Opportunity::active()->count(),
                'events' => Event::count(),
                'upcoming_events' => Event::upcoming()->count(),
                'users' => User::count(),
                'providers' => User::where('role', 'provider')->count(),
            ];
        });
    }

    public function invalidate(): void
    {
        $this->activeServices = null;
        $this->openRequests = null;
        $this->activeOpportunities = null;
        $this->scheduledEvents = null;
        $this->recentActivityLogs = null;
        $this->allProviders = null;
        $this->allUsers = null;

        $keys = [
            self::CACHE_PREFIX.'active_services',
            self::CACHE_PREFIX.'open_requests',
            self::CACHE_PREFIX.'all_requests',
            self::CACHE_PREFIX.'active_opportunities',
            self::CACHE_PREFIX.'scheduled_events',
            self::CACHE_PREFIX.'providers',
            self::CACHE_PREFIX.'users',
            self::CACHE_PREFIX.'req_by_cat',
            self::CACHE_PREFIX.'svc_by_cat',
            self::CACHE_PREFIX.'resolved_count',
            self::CACHE_PREFIX.'totals',
        ];
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    public function requestActivityCountByPeriod(string $start, string $end): array
    {
        return Cache::remember(self::CACHE_PREFIX."activity_{$start}_{$end}", self::CACHE_TTL, function () use ($start, $end) {
            return ActivityLog::whereBetween('created_at', [$start, $end])
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray();
        });
    }
}
