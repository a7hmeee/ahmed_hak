<?php

namespace App\Enums;

enum ServiceStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Busy = 'busy';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Busy => 'Busy',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'emerald',
            self::Inactive => 'slate',
            self::Busy => 'amber',
        };
    }
}
