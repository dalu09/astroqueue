<?php

namespace App\Enums;

enum TelescopeStatus: string
{
    case Online = 'online';
    case Maintenance = 'maintenance';
    case WeatherHold = 'weather_hold';

    public function isOperational(): bool
    {
        return $this === self::Online;
    }
}