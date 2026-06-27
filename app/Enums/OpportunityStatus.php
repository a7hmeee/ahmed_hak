<?php

namespace App\Enums;

enum OpportunityStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Expired => 'Expired',
            self::Closed => 'Closed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'emerald',
            self::Expired => 'amber',
            self::Closed => 'slate',
        };
    }
}
