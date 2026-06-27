<?php

namespace App\Enums;

enum Category: string
{
    case Medical = 'medical';
    case Transport = 'transport';
    case Farming = 'farming';
    case Education = 'education';
    case Housing = 'housing';
    case Emergency = 'emergency';
    case Technology = 'technology';
    case Social = 'social';
    case Infrastructure = 'infrastructure';
    case General = 'general';

    public function label(): string
    {
        return match ($this) {
            self::Medical => 'Medical',
            self::Transport => 'Transport',
            self::Farming => 'Farming',
            self::Education => 'Education',
            self::Housing => 'Housing',
            self::Emergency => 'Emergency',
            self::Technology => 'Technology',
            self::Social => 'Social',
            self::Infrastructure => 'Infrastructure',
            self::General => 'General',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Medical => 'red',
            self::Transport => 'cyan',
            self::Farming => 'green',
            self::Education => 'blue',
            self::Housing => 'amber',
            self::Emergency => 'red',
            self::Technology => 'indigo',
            self::Social => 'pink',
            self::Infrastructure => 'slate',
            self::General => 'slate',
        };
    }
}
