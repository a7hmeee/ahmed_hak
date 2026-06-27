<?php

namespace App\Enums;

enum ActivityType: string
{
    case ServiceCreated = 'service_created';
    case ServiceUpdated = 'service_updated';
    case RequestCreated = 'request_created';
    case RequestInProgress = 'request_in_progress';
    case RequestResolved = 'request_resolved';
    case OpportunityCreated = 'opportunity_created';
    case OpportunityClosed = 'opportunity_closed';
    case EventCreated = 'event_created';
    case EventCancelled = 'event_cancelled';

    public function label(): string
    {
        return match ($this) {
            self::ServiceCreated => 'New service added',
            self::ServiceUpdated => 'Service updated',
            self::RequestCreated => 'New help request',
            self::RequestInProgress => 'Request being handled',
            self::RequestResolved => 'Request resolved',
            self::OpportunityCreated => 'New opportunity posted',
            self::OpportunityClosed => 'Opportunity closed',
            self::EventCreated => 'Event created',
            self::EventCancelled => 'Event cancelled',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::ServiceCreated, self::ServiceUpdated => 'wrench',
            self::RequestCreated, self::RequestInProgress, self::RequestResolved => 'clipboard',
            self::OpportunityCreated, self::OpportunityClosed => 'light-bulb',
            self::EventCreated, self::EventCancelled => 'calendar',
        };
    }
}
