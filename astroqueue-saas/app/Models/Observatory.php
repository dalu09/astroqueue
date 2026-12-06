<?php

namespace App\Models;

use App\Enums\PlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Observatory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'plan',
        'max_telescopes',
        'monthly_request_quota',
        'latitude',
        'longitude',
        'elevation_m',
        'timezone',
        'webhook_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'plan' => PlanType::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function telescopes(): HasMany
    {
        return $this->hasMany(Telescope::class);
    }

    public function observationRequests(): HasMany
    {
        return $this->hasMany(ObservationRequest::class);
    }
}