<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreObservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $observatoryId = $this->user()->observatory_id;

        return [
            'telescope_id' => [
                'required',
                Rule::exists('telescopes', 'id')->where('observatory_id', $observatoryId),
            ],
            'target_name' => ['required', 'string', 'max:120'],
            'ra_deg' => ['required', 'numeric', 'gte:0', 'lt:360'],
            'dec_deg' => ['required', 'numeric', 'gte:-90', 'lte:90'],
            'filter' => ['required', 'string', 'max:10'],
            'exposure_sec' => ['required', 'integer', 'min:1', 'max:7200'],
            'subframes_count' => ['required', 'integer', 'min:1', 'max:200'],
            'priority' => ['required', 'integer', 'min:1', 'max:5'],
            'scheduled_start' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}