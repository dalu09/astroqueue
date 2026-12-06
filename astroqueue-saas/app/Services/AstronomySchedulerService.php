<?php

namespace App\Services;

use App\Enums\ObservationStatus;
use App\Models\Observatory;
use App\Models\ObservationRequest;
use App\Models\Telescope;
use Carbon\CarbonInterface;
use DomainException;

class AstronomySchedulerService
{
    /**
     * Elevación máxima posible en tránsito meridiano: 90° - |latitud - declinación|
     */
    public function calculateMaxMeridianElevation(float $observatoryLatDeg, float $targetDecDeg): float
    {
        $maxAlt = 90.0 - abs($observatoryLatDeg - $targetDecDeg);
        return round(max(-90.0, min(90.0, $maxAlt)), 2);
    }

    /**
     * Altitud instantánea del objeto celeste (en grados) para una fecha/hora UTC y coordenadas del observatorio.
     */
    public function calculateAltitudeAt(
        Observatory $observatory,
        float $raDeg,
        float $decDeg,
        CarbonInterface $utcTime
    ): float {
        $jd = ($utcTime->getTimestamp() / 86400.0) + 2440587.5;
        $d = $jd - 2451545.0;

        // Tiempo Sidéreo Medio en Greenwich (GMST) en grados
        $gmst = fmod(280.46061837 + 360.98564736629 * $d, 360.0);
        if ($gmst < 0) {
            $gmst += 360.0;
        }

        // Tiempo Sidéreo Local (LST) y Ángulo Horario (HA)
        $lst = fmod($gmst + $observatory->longitude, 360.0);
        $haDeg = fmod($lst - $raDeg + 540.0, 360.0) - 180.0;

        $latRad = deg2rad($observatory->latitude);
        $decRad = deg2rad($decDeg);
        $haRad = deg2rad($haDeg);

        $sinAlt = sin($latRad) * sin($decRad) + cos($latRad) * cos($decRad) * cos($haRad);
        $sinAlt = max(-1.0, min(1.0, $sinAlt));

        return round(rad2deg(asin($sinAlt)), 2);
    }

    /**
     * Verifica que el telescopio esté operativo, el filtro exista, el objeto sea visible y no haya solapamientos.
     */
    public function validateScheduleWindow(
        Telescope $telescope,
        float $raDeg,
        float $decDeg,
        string $filter,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $ignoreRequestId = null
    ): float {
        if (!$telescope->status->isOperational()) {
            throw new DomainException("Telescope {$telescope->code} is currently {$telescope->status->value}.");
        }

        $filters = $telescope->available_filters ?? [];
        if (!empty($filters) && !in_array($filter, $filters, true)) {
            throw new DomainException("Filter '{$filter}' is not installed on {$telescope->code}.");
        }

        if ($end->lte($start)) {
            throw new DomainException('Scheduled end time must be after start time.');
        }

        $observatory = $telescope->observatory;
        $maxMeridianAlt = $this->calculateMaxMeridianElevation($observatory->latitude, $decDeg);

        if ($maxMeridianAlt < $telescope->min_elevation_deg) {
            throw new DomainException(
                "Target never reaches minimum elevation ({$telescope->min_elevation_deg}°) from this latitude (max: {$maxMeridianAlt}°)."
            );
        }

        $midTime = $start->copy()->addSeconds((int) ($start->diffInSeconds($end) / 2));
        $altitudeAtMid = $this->calculateAltitudeAt($observatory, $raDeg, $decDeg, $midTime);

        if ($altitudeAtMid < $telescope->min_elevation_deg) {
            throw new DomainException(
                "Target altitude at mid-exposure ({$altitudeAtMid}°) is below horizon limit ({$telescope->min_elevation_deg}°)."
            );
        }

        // Verificar solapamiento de ventana en el mismo telescopio
        $overlapExists = ObservationRequest::withoutGlobalScopes()
            ->where('telescope_id', $telescope->id)
            ->whereIn('status', [ObservationStatus::Scheduled->value, ObservationStatus::Capturing->value])
            ->when($ignoreRequestId !== null, fn ($q) => $q->where('id', '!=', $ignoreRequestId))
            ->where(function ($query) use ($start, $end) {
                $query->where('scheduled_start', '<', $end)
                      ->where('scheduled_end', '>', $start);
            })
            ->exists();

        if ($overlapExists) {
            throw new DomainException("Schedule conflict: {$telescope->code} already has an observation booked in that time window.");
        }

        return $altitudeAtMid;
    }
}