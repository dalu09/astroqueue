@extends('layouts.saas')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
    <div>
        <h1 style="margin:0;">Observation Queue</h1>
        <span class="muted" id="queue-count-badge">{{ $observations->count() }} requests</span>
    </div>
    <a href="{{ route('observations.create') }}" class="btn">+ New Observation</a>
</div>

<div class="card">
    <div class="form-grid" style="margin-bottom:1rem;">
        <div>
            <label class="muted">Search Target</label>
            <input type="text" id="filter-search" placeholder="e.g. NGC 3372, M42...">
        </div>
        <div>
            <label class="muted">Status</label>
            <select id="filter-status">
                <option value="">All Statuses</option>
                <option value="queued">Queued</option>
                <option value="scheduled">Scheduled</option>
                <option value="capturing">Capturing</option>
                <option value="completed">Completed</option>
                <option value="aborted">Aborted</option>
            </select>
        </div>
        <div>
            <label class="muted">Telescope</label>
            <select id="filter-telescope">
                <option value="">All Telescopes</option>
                @foreach($telescopes as $scope)
                    <option value="{{ $scope->id }}">{{ $scope->code }} — {{ $scope->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Priority</th>
                <th>Target (J2000)</th>
                <th>Telescope</th>
                <th>Filter</th>
                <th>Integration</th>
                <th>Max Alt</th>
                <th>Status</th>
                <th>Requester</th>
            </tr>
        </thead>
        <tbody id="observations-tbody">
            @foreach($observations as $obs)
                <tr>
                    <td><span class="badge">P{{ $obs->priority }}</span></td>
                    <td>
                        <strong>{{ $obs->target_name }}</strong><br>
                        <small class="muted">RA {{ number_format($obs->ra_deg, 2) }}° / Dec {{ number_format($obs->dec_deg, 2) }}°</small>
                    </td>
                    <td><code>{{ $obs->telescope->code }}</code></td>
                    <td><span class="chip">{{ $obs->filter }}</span></td>
                    <td>{{ $obs->subframes_count }} × {{ $obs->exposure_sec }}s ({{ round($obs->totalIntegrationSeconds() / 60) }}m)</td>
                    <td>{{ $obs->calculated_max_elevation_deg !== null ? $obs->calculated_max_elevation_deg . '°' : '—' }}</td>
                    <td><span class="status status-{{ $obs->status->value }}">{{ strtoupper($obs->status->value) }}</span></td>
                    <td>{{ $obs->requester->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection