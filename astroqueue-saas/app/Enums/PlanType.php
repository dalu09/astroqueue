<?php

namespace App\Enums;

enum PlanType: string
{
    case Academic = 'academic';
    case Pro = 'pro';
    case Enterprise = 'enterprise';

    public function label(): string
    {
        return match ($this) {
            self::Academic => 'Academic (Free Tier)',
            self::Pro => 'Observatory Pro',
            self::Enterprise => 'Global Network Enterprise',
        };
    }

    public function defaultMaxTelescopes(): int
    {
        return match ($this) {
            self::Academic => 1,
            self::Pro => 5,
            self::Enterprise => 25,
        };
    }

    public function defaultMonthlyQuota(): int
    {
        return match ($this) {
            self::Academic => 25,
            self::Pro => 500,
            self::Enterprise => 10000,
        };
    }
}