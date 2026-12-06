<?php

namespace App\Services;

use App\Models\Observatory;
use DomainException;

class QuotaService
{
    public function ensureCanAddTelescope(Observatory $observatory): void
    {
        $currentCount = $observatory->telescopes()->withoutGlobalScopes()->count();

        if ($currentCount >= $observatory->max_telescopes) {
            throw new DomainException(
                "Plan limit reached: {$observatory->plan->label()} allows up to {$observatory->max_telescopes} telescope(s)."
            );
        }
    }

    public function ensureCanCreateObservation(Observatory $observatory): void
    {
        $monthlyCount = $observatory->observationRequests()
            ->withoutGlobalScopes()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        if ($monthlyCount >= $observatory->monthly_request_quota) {
            throw new DomainException(
                "Monthly quota exceeded ({$monthlyCount}/{$observatory->monthly_request_quota} requests). Upgrade your plan."
            );
        }
    }

    public function usageSummary(Observatory $observatory): array
    {
        $telescopesUsed = $observatory->telescopes()->withoutGlobalScopes()->count();
        $requestsUsed = $observatory->observationRequests()
            ->withoutGlobalScopes()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return [
            'plan' => $observatory->plan->label(),
            'telescopes_used' => $telescopesUsed,
            'telescopes_max' => $observatory->max_telescopes,
            'requests_used' => $requestsUsed,
            'requests_max' => $observatory->monthly_request_quota,
            'requests_pct' => min(100, (int) round(($requestsUsed / max(1, $observatory->monthly_request_quota)) * 100)),
        ];
    }
}