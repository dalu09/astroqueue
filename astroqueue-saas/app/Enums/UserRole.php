<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner = 'owner';
    case Scheduler = 'scheduler';
    case Astronomer = 'astronomer';

    public function canManageTelescopes(): bool
    {
        return $this === self::Owner;
    }

    public function canScheduleObservations(): bool
    {
        return in_array($this, [self::Owner, self::Scheduler], true);
    }
}