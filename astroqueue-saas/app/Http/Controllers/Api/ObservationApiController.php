<?php

namespace App\Http\Controllers\Api;

use App\Enums\ObservationStatus;
use App\Http\Controllers\Controller;
use App\Models\ObservationRequest;
use App\Models\Telescope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ObservationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ObservationRequest::with(['telescope', 'requester'])
            ->orderBy('priority')
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('telescope_id')) {
            $query->where('telescope_id', $request->integer('telescope_id'));
        }

        if ($request->filled('search')) {
            $term = '%' . trim($request->string('search')->toString()) . '%';
            $query->where('target_name', 'ilike', $term);
        }

        $items = $query->get()->map(fn (ObservationRequest $obs) => [
            'id' => $obs->id,
            'target_name' => $obs->target_name,
            'ra_deg' => $obs->ra_deg,
            'dec_deg' => $obs->dec_deg,
            'filter' => $obs->filter,
            'exposure_sec' => $obs->exposure_sec,
            'subframes_count' => $obs->subframes_count,
            'total_integration_sec' => $obs->totalIntegrationSeconds(),
            'priority' => $obs->priority,
            'status' => $obs->status->value,
            'max_elevation_deg' => $obs->calculated_max_elevation_deg,
            'scheduled_start' => $obs->scheduled_start?->toIso8601String(),
            'scheduled_end' => $obs->scheduled_end?->toIso8601String(),
            'telescope' => [
                'id' => $obs->telescope?->id,
                'code' => $obs->telescope?->code ?? 'N/A',
                'name' => $obs->telescope?->name ?? 'Unknown',
            ],
            'requester' => $obs->requester?->name ?? 'Unknown',
        ]);

        return response()->json([
            'observatory' => $request->user()->observatory->name,
            'count' => $items->count(),
            'data' => $items,
        ]);
    }

    public function timeline(Request $request): JsonResponse
    {
        $telescopes = Telescope::orderBy('code')->get(['id', 'observatory_id', 'code', 'name', 'status']);

        $scheduled = ObservationRequest::with('telescope')
            ->whereIn('status', [ObservationStatus::Scheduled->value, ObservationStatus::Capturing->value])
            ->whereNotNull('scheduled_start')
            ->whereNotNull('scheduled_end')
            ->get()
            ->map(fn (ObservationRequest $obs) => [
                'id' => $obs->id,
                'telescope_id' => $obs->telescope_id,
                'telescope_code' => $obs->telescope?->code ?? 'N/A',
                'target_name' => $obs->target_name,
                'filter' => $obs->filter,
                'priority' => $obs->priority,
                'start_iso' => $obs->scheduled_start->toIso8601String(),
                'end_iso' => $obs->scheduled_end->toIso8601String(),
            ]);

        return response()->json([
            'window_start_iso' => now()->subHours(1)->startOfHour()->toIso8601String(),
            'window_end_iso' => now()->addHours(11)->startOfHour()->toIso8601String(),
            'telescopes' => $telescopes,
            'blocks' => $scheduled,
        ]);
    }
}