<?php

namespace App\Enums;

enum Role: string
{
    case Resident = 'resident';
    case Provider = 'provider';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Resident => 'Resident',
            self::Provider => 'Service Provider',
            self::Admin => 'Administrator',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Resident => 'slate',
            self::Provider => 'emerald',
            self::Admin => 'purple',
        };
    }
}
