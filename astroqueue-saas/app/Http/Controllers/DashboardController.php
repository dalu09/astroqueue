<?php

namespace App\Http\Controllers;

use App\Enums\ObservationStatus;
use App\Models\ObservationRequest;
use App\Models\Telescope;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, QuotaService $quotaService): View
    {
        $user = $request->user();
        $observatory = $user->observatory;

        // Global Scope filtra automáticamente por observatory_id del usuario autenticado
        $telescopes = Telescope::orderBy('code')->get();
        $recentObservations = ObservationRequest::with(['telescope', 'requester'])
            ->orderBy('priority')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $metrics = [
            'queued' => ObservationRequest::where('status', ObservationStatus::Queued->value)->count(),
            'scheduled' => ObservationRequest::where('status', ObservationStatus::Scheduled->value)->count(),
            'completed' => ObservationRequest::where('status', ObservationStatus::Completed->value)->count(),
            'online_telescopes' => $telescopes->filter(fn ($t) => $t->status->isOperational())->count(),
        ];

        $quota = $quotaService->usageSummary($observatory);
        $demoUsers = User::with('observatory')->orderBy('observatory_id')->get();

        return view('dashboard.index', compact(
            'observatory',
            'telescopes',
            'recentObservations',
            'metrics',
            'quota',
            'demoUsers'
        ));
    }
}