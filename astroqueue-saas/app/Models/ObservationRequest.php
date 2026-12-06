<?php

namespace App\Models;

use App\Enums\ObservationStatus;
use App\Models\Concerns\BelongsToObservatory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObservationRequest extends Model
{
    use HasFactory, BelongsToObservatory;

    protected $fillable = [
        'observatory_id',
        'telescope_id',
        'user_id',
        'target_name',
        'ra_deg',
        'dec_deg',
        'filter',
        'exposure_sec',
        'subframes_count',
        'priority',
        'scheduled_start',
        'scheduled_end',
        'calculated_max_elevation_deg',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'ra_deg' => 'float',
            'dec_deg' => 'float',
            'calculated_max_elevation_deg' => 'float',
            'scheduled_start' => 'datetime',
            'scheduled_end' => 'datetime',
            'status' => ObservationStatus::class,
        ];
    }

    public function telescope(): BelongsTo
    {
        return $this->belongsTo(Telescope::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(ObservationAuditLog::class);
    }

    public function totalIntegrationSeconds(): int
    {
        return $this->exposure_sec * $this->subframes_count;
    }
}