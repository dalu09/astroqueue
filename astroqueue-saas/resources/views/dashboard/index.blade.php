@extends('layouts.saas')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="margin:0;">{{ $observatory->name }}</h1>
        <p class="muted" style="margin:0.25rem 0 0;">
            Lat: {{ $observatory->latitude }}° | Lon: {{ $observatory->longitude }}° | Elev: {{ $observatory->elevation_m }}m | Plan: <strong>{{ $quota['plan'] }}</strong>
        </p>
    </div>
    <a href="{{ route('observations.create') }}" class="btn">+ Schedule Observation</a>
</div>

<div class="grid-4">
    <div class="card">
        <div class="muted">Queued Targets</div>
        <div class="kpi-value">{{ $metrics['queued'] }}</div>
    </div>
    <div class="card">
        <div class="muted">Scheduled Night Runs</div>
        <div class="kpi-value">{{ $metrics['scheduled'] }}</div>
    </div>
    <div class="card">
        <div class="muted">Telescopes Online</div>
        <div class="kpi-value">{{ $metrics['online_telescopes'] }} / {{ $quota['telescopes_max'] }}</div>
    </div>
    <div class="card">
        <div class="muted">Monthly SaaS Quota</div>
        <div class="kpi-value">{{ $quota['requests_used'] }} / {{ $quota['requests_max'] }}</div>
        <div class="muted">{{ $quota['requests_pct'] }}% consumed</div>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0;">Nightly Telescope Schedule Timeline (UTC)</h2>
    <p class="muted">Live schedule blocks rendered via TypeScript HTML5 Canvas from <code>/api/internal/timeline</code>.</p>
    <canvas id="night-timeline-canvas" width="1120" height="160" style="width:100%; border-radius:8px;"></canvas>
</div>

<div class="card">
    <h2 style="margin-top:0;">Observatory Fleet</h2>
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Instrument</th>
                <th>Optics</th>
                <th>Min Alt</th>
                <th>Filters</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($telescopes as $scope)
                <tr>
                    <td><code>{{ $scope->code }}</code></td>
                    <td>{{ $scope->name }}</td>
                    <td>{{ $scope->aperture_mm }}mm f/{{ $scope->focalRatio() }}</td>
                    <td>{{ $scope->min_elevation_deg }}°</td>
                    <td>{{ implode(', ', $scope->available_filters ?? []) }}</td>
                    <td><span class="chip">{{ strtoupper($scope->status->value) }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection