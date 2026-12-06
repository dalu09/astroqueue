<?php

namespace App\Models;

use App\Models\Concerns\BelongsToObservatory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObservationAuditLog extends Model
{
    use BelongsToObservatory;

    protected $fillable = [
        'observatory_id',
        'observation_request_id',
        'user_id',
        'previous_status',
        'new_status',
        'comment',
    ];

    public function observationRequest(): BelongsTo
    {
        return $this->belongsTo(ObservationRequest::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}