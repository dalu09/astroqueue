<?php

namespace App\Enums;

enum ObservationStatus: string
{
    case Draft = 'draft';
    case Queued = 'queued';
    case Scheduled = 'scheduled';
    case Capturing = 'capturing';
    case Completed = 'completed';
    case Aborted = 'aborted';

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Draft => in_array($next, [self::Queued, self::Aborted], true),
            self::Queued => in_array($next, [self::Scheduled, self::Aborted], true),
            self::Scheduled => in_array($next, [self::Capturing, self::Queued, self::Aborted], true),
            self::Capturing => in_array($next, [self::Completed, self::Aborted], true),
            self::Completed, self::Aborted => false,
        };
    }
}