<?php

namespace App\Http\Controllers;

use App\Enums\ObservationStatus;
use App\Http\Requests\StoreObservationRequest;
use App\Models\ObservationAuditLog;
use App\Models\ObservationRequest;
use App\Models\Telescope;
use App\Models\User;
use App\Services\AstronomySchedulerService;
use App\Services\QuotaService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObservationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $observatory = $request->user()->observatory;
        $telescopes = Telescope::orderBy('code')->get();
        $observations = ObservationRequest::with(['telescope', 'requester'])
            ->orderBy('priority')
            ->orderByDesc('created_at')
            ->get();
        $demoUsers = User::with('observatory')->orderBy('observatory_id')->get();

        return view('observations.index', compact('observatory', 'telescopes', 'observations', 'demoUsers'));
    }

    public function create(Request $request, QuotaService $quotaService): View
    {
        $observatory = $request->user()->observatory;
        $telescopes = Telescope::orderBy('code')->get();
        $quota = $quotaService->usageSummary($observatory);
        $demoUsers = User::with('observatory')->orderBy('observatory_id')->get();

        return view('observations.create', compact('observatory', 'telescopes', 'quota', 'demoUsers'));
    }

    public function store(
        StoreObservationRequest $request,
        QuotaService $quotaService,
        AstronomySchedulerService $scheduler
    ): RedirectResponse {
        $user = $request->user();
        $observatory = $user->observatory;
        $validated = $request->validated();

        try {
            $quotaService->ensureCanCreateObservation($observatory);

            $telescope = Telescope::findOrFail($validated['telescope_id']);
            $totalSeconds = (int) $validated['exposure_sec'] * (int) $validated['subframes_count'];

            $status = ObservationStatus::Queued;
            $scheduledStart = null;
            $scheduledEnd = null;
            $maxElevation = $scheduler->calculateMaxMeridianElevation(
                $observatory->latitude,
                (float) $validated['dec_deg']
            );

            if (!empty($validated['scheduled_start'])) {
                $scheduledStart = Carbon::parse($validated['scheduled_start'], $observatory->timezone)->utc();
                $scheduledEnd = $scheduledStart->copy()->addSeconds($totalSeconds);

                $maxElevation = $scheduler->validateScheduleWindow(
                    $telescope,
                    (float) $validated['ra_deg'],
                    (float) $validated['dec_deg'],
                    $validated['filter'],
                    $scheduledStart,
                    $scheduledEnd
                );

                $status = ObservationStatus::Scheduled;
            }

            $observation = ObservationRequest::create([
                'observatory_id' => $observatory->id,
                'telescope_id' => $telescope->id,
                'user_id' => $user->id,
                'target_name' => $validated['target_name'],
                'ra_deg' => $validated['ra_deg'],
                'dec_deg' => $validated['dec_deg'],
                'filter' => $validated['filter'],
                'exposure_sec' => $validated['exposure_sec'],
                'subframes_count' => $validated['subframes_count'],
                'priority' => $validated['priority'],
                'scheduled_start' => $scheduledStart,
                'scheduled_end' => $scheduledEnd,
                'calculated_max_elevation_deg' => $maxElevation,
                'status' => $status->value,
                'notes' => $validated['notes'] ?? null,
            ]);

            ObservationAuditLog::create([
                'observatory_id' => $observatory->id,
                'observation_request_id' => $observation->id,
                'user_id' => $user->id,
                'previous_status' => null,
                'new_status' => $status->value,
                'comment' => $status === ObservationStatus::Scheduled
                    ? "Scheduled on {$telescope->code} (altitude: {$maxElevation}°)."
                    : 'Added to observation queue.',
            ]);

            return redirect()
                ->route('observations.index')
                ->with('status', "Observation '{$observation->target_name}' created ({$status->value}).");
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->withErrors(['domain' => $e->getMessage()]);
        }
    }

    public function updateStatus(Request $request, ObservationRequest $observation): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $nextStatus = ObservationStatus::tryFrom($request->string('status')->toString());
        if (!$nextStatus || !$observation->status->canTransitionTo($nextStatus)) {
            return back()->withErrors([
                'domain' => "Invalid transition from '{$observation->status->value}' to '{$request->input('status')}'.",
            ]);
        }

        $previous = $observation->status->value;
        $observation->update(['status' => $nextStatus->value]);

        ObservationAuditLog::create([
            'observatory_id' => $observation->observatory_id,
            'observation_request_id' => $observation->id,
            'user_id' => $request->user()->id,
            'previous_status' => $previous,
            'new_status' => $nextStatus->value,
            'comment' => $request->input('comment', "Status updated to {$nextStatus->value}."),
        ]);

        return back()->with('status', "Updated {$observation->target_name} to {$nextStatus->value}.");
    }
}