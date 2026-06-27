<?php

namespace App\Providers;

use App\Livewire\ActivityFeed;
use App\Livewire\AdminEventDetail;
use App\Livewire\AdminOpportunityDetail;
use App\Livewire\AdminRequestDetail;
use App\Livewire\AdminServiceDetail;
use App\Livewire\AICopilot;
use App\Livewire\AISummary;
use App\Livewire\AITimeline;
use App\Livewire\CommandPalette;
use App\Livewire\CommunityAnalytics;
use App\Livewire\CommunityIntelligence;
use App\Livewire\CommunityMap;
use App\Livewire\CommunityMapPreview;
use App\Livewire\CommunityPulse;
use App\Livewire\DailyBriefing;
use App\Livewire\DashboardAICards;
use App\Livewire\DashboardOverview;
use App\Livewire\EventsManager;
use App\Livewire\HealthGauge;
use App\Livewire\OpportunitiesManager;
use App\Livewire\PublicLanding;
use App\Livewire\RequestsManager;
use App\Livewire\ServiceDetail;
use App\Livewire\ServicesManager;
use App\Livewire\UserProfile;
use App\Livewire\AdminUsers;
use App\Livewire\AdminUserProfile;
use App\Livewire\GlobalSearch;
use App\Livewire\NotificationDropdown;
use App\Livewire\SmartAlerts;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();

        Livewire::component('dashboard-ai-cards', DashboardAICards::class);
        Livewire::component('dashboard-overview', DashboardOverview::class);
        Livewire::component('community-pulse', CommunityPulse::class);
        Livewire::component('activity-feed', ActivityFeed::class);
        Livewire::component('community-map-preview', CommunityMapPreview::class);
        Livewire::component('community-intelligence', CommunityIntelligence::class);
        Livewire::component('community-map', CommunityMap::class);
        Livewire::component('community-analytics', CommunityAnalytics::class);
        Livewire::component('services-manager', ServicesManager::class);
        Livewire::component('requests-manager', RequestsManager::class);
        Livewire::component('opportunities-manager', OpportunitiesManager::class);
        Livewire::component('events-manager', EventsManager::class);
        Livewire::component('public-landing', PublicLanding::class);
        Livewire::component('service-detail', ServiceDetail::class);
        Livewire::component('user-profile', UserProfile::class);
        Livewire::component('admin-service-detail', AdminServiceDetail::class);
        Livewire::component('admin-request-detail', AdminRequestDetail::class);
        Livewire::component('admin-opportunity-detail', AdminOpportunityDetail::class);
        Livewire::component('admin-event-detail', AdminEventDetail::class);

        Livewire::component('ai-copilot', AICopilot::class);
        Livewire::component('command-palette', CommandPalette::class);
        Livewire::component('smart-alerts', SmartAlerts::class);
        Livewire::component('health-gauge', HealthGauge::class);
        Livewire::component('daily-briefing', DailyBriefing::class);
        Livewire::component('ai-timeline', AITimeline::class);
        Livewire::component('ai-summary', AISummary::class);

        Livewire::component('admin-users', AdminUsers::class);
        Livewire::component('admin-user-profile', AdminUserProfile::class);
        Livewire::component('global-search', GlobalSearch::class);
        Livewire::component('notification-dropdown', NotificationDropdown::class);
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
        RateLimiter::for('password', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
        RateLimiter::for('ai', fn (Request $request) => Limit::perMinute(10)->by(auth()->id() ?? $request->ip()));

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
