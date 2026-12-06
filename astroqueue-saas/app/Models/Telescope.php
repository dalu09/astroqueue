<?php

namespace App\Models;

use App\Enums\TelescopeStatus;
use App\Models\Concerns\BelongsToObservatory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Telescope extends Model
{
    use HasFactory, BelongsToObservatory;

    protected $fillable = [
        'observatory_id',
        'name',
        'code',
        'aperture_mm',
        'focal_length_mm',
        'min_elevation_deg',
        'available_filters',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'available_filters' => 'array',
            'min_elevation_deg' => 'float',
            'status' => TelescopeStatus::class,
        ];
    }

    public function observationRequests(): HasMany
    {
        return $this->hasMany(ObservationRequest::class);
    }

    public function focalRatio(): float
    {
        return round($this->focal_length_mm / max(1, $this->aperture_mm), 1);
    }
}