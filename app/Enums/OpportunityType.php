<?php

namespace App\Enums;

enum OpportunityType: string
{
    case Job = 'job';
    case Training = 'training';
    case Volunteer = 'volunteer';
    case Business = 'business';

    public function label(): string
    {
        return match ($this) {
            self::Job => 'Job',
            self::Training => 'Training',
            self::Volunteer => 'Volunteer',
            self::Business => 'Business',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Job => 'blue',
            self::Training => 'purple',
            self::Volunteer => 'emerald',
            self::Business => 'orange',
        };
    }
}
