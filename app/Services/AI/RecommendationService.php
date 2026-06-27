<?php

namespace App\Services\AI;

use App\Enums\Category;

class RecommendationService
{
    public function __construct(
        private ContextBuilder $context,
        private CommunityInsightService $insights,
        private TrendAnalysisService $trends,
        private RiskDetectionService $risks
    ) {}

    public function generate(): array
    {
        $recommendations = array_merge(
            $this->categoryRecommendations(),
            $this->criticalRecommendations(),
            $this->engagementRecommendations(),
            $this->providerRecommendations()
        );

        usort($recommendations, fn ($a, $b) => ($b['priority'] ?? 0) <=> ($a['priority'] ?? 0));

        return [
            'recommendations' => $recommendations,
            'count' => count($recommendations),
            'top' => $recommendations[0] ?? null,
        ];
    }

    private function categoryRecommendations(): array
    {
        $result = [];
        $requestCounts = $this->context->requestCountByCategory();
        $serviceCounts = $this->context->serviceCountByCategory();
        $allCategories = Category::cases();

        foreach ($allCategories as $cat) {
            $value = $cat->value;
            $requests = $requestCounts[$value] ?? 0;
            $services = $serviceCounts[$value] ?? 0;

            if ($requests > 0 && $services === 0) {
                $result[] = [
                    'type' => 'service_gap',
                    'title' => "Increase {$cat->label()} Services",
                    'description' => "{$requests} community requests in {$cat->label()} but no active service providers. This is a critical gap.",
                    'why' => "Our analysis shows {$requests} open requests in {$cat->label()} with zero service coverage. Residents are actively seeking help but no providers are available to meet this demand.",
                    'category' => $value,
                    'priority' => 95,
                ];
            } elseif ($requests > 5 && $services < 3) {
                $ratio = round($requests / max($services, 1));
                $result[] = [
                    'type' => 'underserved_category',
                    'title' => "Expand {$cat->label()} Coverage",
                    'description' => "High demand in {$cat->label()} with {$requests} requests but only {$services} providers.",
                    'why' => "Each {$cat->label()} provider serves approximately {$ratio} open requests on average. Adding more providers would significantly reduce wait times and improve community satisfaction.",
                    'category' => $value,
                    'priority' => 70,
                ];
            } elseif ($requests >= 3 && $services >= 3) {
                $result[] = [
                    'type' => 'balanced_category',
                    'title' => "Maintain {$cat->label()} Services",
                    'description' => "{$cat->label()} has {$services} providers handling {$requests} requests. Current coverage is adequate.",
                    'why' => "The ratio of providers to requests in {$cat->label()} is healthy. Continue supporting existing providers to maintain this balance.",
                    'category' => $value,
                    'priority' => 30,
                ];
            }
        }

        return $result;
    }

    private function criticalRecommendations(): array
    {
        $result = [];
        $critical = $this->context->urgentRequests()->count();

        if ($critical >= 3) {
            $result[] = [
                'type' => 'critical_response',
                'title' => 'Immediate Critical Response Needed',
                'description' => "{$critical} critical requests require urgent provider assignment.",
                'why' => "Critical requests represent urgent needs such as medical emergencies or safety concerns. Each hour of delay increases risk to community members. We recommend activating all available providers in the affected categories.",
                'priority' => 100,
            ];
        }

        $waiting = $this->context->requestsOlderThanHours(72)->count();
        if ($waiting >= 3) {
            $result[] = [
                'type' => 'aging_requests',
                'title' => 'Address Aging Open Requests',
                'description' => "{$waiting} requests have been open for over 72 hours.",
                'why' => "Long wait times indicate a mismatch between available services and community needs. These unresolved requests may escalate in urgency over time.",
                'priority' => 85,
            ];
        }

        return $result;
    }

    private function engagementRecommendations(): array
    {
        $result = [];
        $recentLogs = $this->context->recentActivityLogs(48);
        $activityCount = $recentLogs->count();

        if ($activityCount < 5) {
            $result[] = [
                'type' => 'community_engagement',
                'title' => 'Boost Community Engagement',
                'description' => "Only {$activityCount} activities in the last 48 hours. Community engagement is low.",
                'why' => "Low activity levels suggest residents may not be aware of available services or opportunities. Consider organizing community events, sending notifications, or launching awareness campaigns.",
                'priority' => 55,
            ];
        }

        $upcomingEvents = $this->context->scheduledEvents()->count();
        if ($upcomingEvents === 0) {
            $result[] = [
                'type' => 'events_needed',
                'title' => 'Schedule Community Events',
                'description' => 'No upcoming events are scheduled. Events strengthen community bonds.',
                'why' => 'Community events create opportunities for residents to connect, share resources, and build trust. Regular events correlate with higher service utilization and faster request resolution.',
                'priority' => 45,
            ];
        }

        return $result;
    }

    private function providerRecommendations(): array
    {
        $result = [];
        $providers = $this->context->allProviders();

        $inactiveCount = $providers->filter(fn ($p) => ($p->services_count ?? 0) === 0)->count();
        if ($inactiveCount > 0) {
            $result[] = [
                'type' => 'inactive_providers',
                'title' => 'Reactivate Inactive Providers',
                'description' => "{$inactiveCount} registered providers have no active services.",
                'why' => "Providers who registered but haven't listed services represent untapped capacity. Reaching out to them with support and incentives could quickly increase service availability without requiring new recruitment.",
                'priority' => 60,
            ];
        }

        return $result;
    }
}
