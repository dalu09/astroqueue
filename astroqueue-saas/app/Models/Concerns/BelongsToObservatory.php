<?php

namespace App\Models\Concerns;

use App\Models\Observatory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToObservatory
{
    public static function bootBelongsToObservatory(): void
    {
        static::addGlobalScope('observatory_tenant', function (Builder $builder) {
            if (Auth::hasUser() && Auth::user()->observatory_id !== null) {
                $builder->where(
                    $builder->getModel()->getTable() . '.observatory_id',
                    Auth::user()->observatory_id
                );
            }
        });

        static::creating(function (Model $model) {
            if (empty($model->observatory_id) && Auth::hasUser()) {
                $model->observatory_id = Auth::user()->observatory_id;
            }
        });
    }

    public function observatory(): BelongsTo
    {
        return $this->belongsTo(Observatory::class);
    }
}