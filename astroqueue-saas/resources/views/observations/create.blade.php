@extends('layouts.saas')

@section('content')
<h1>New Observation Request</h1>

<div class="card">
    <form method="POST" action="{{ route('observations.store') }}">
        @csrf

        <div class="form-grid">
            <div>
                <label class="muted">Target Name</label>
                <input type="text" name="target_name" value="{{ old('target_name') }}" placeholder="e.g. NGC 2244 (Rosette Nebula)" required>
            </div>
            <div>
                <label class="muted">Telescope</label>
                <select name="telescope_id" required>
                    @foreach($telescopes as $scope)
                        <option value="{{ $scope->id }}" @selected(old('telescope_id') == $scope->id)>
                            {{ $scope->code }} ({{ $scope->name }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="muted">Filter</label>
                <input type="text" name="filter" value="{{ old('filter', 'Ha') }}" placeholder="L, R, G, B, Ha, OIII" required>
            </div>
            <div>
                <label class="muted">Priority (1 = Urgent, 5 = Low)</label>
                <select name="priority">
                    @for($p = 1; $p <= 5; $p++)
                        <option value="{{ $p }}" @selected(old('priority', 2) == $p)>Priority {{ $p }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <hr style="border-color:var(--border); margin:1.25rem 0;">

        <div class="form-grid">
            <div>
                <label class="muted">RA Sexagesimal Helper (HH:MM:SS)</label>
                <input type="text" id="ra_sexagesimal" placeholder="e.g. 06:31:55">
            </div>
            <div>
                <label class="muted">Dec Sexagesimal Helper (±DD:MM:SS)</label>
                <input type="text" id="dec_sexagesimal" placeholder="e.g. +04:56:30">
            </div>
            <div>
                <label class="muted">RA (Decimal Degrees 0–360)</label>
                <input type="number" step="0.000001" id="ra_deg" name="ra_deg" value="{{ old('ra_deg') }}" required>
            </div>
            <div>
                <label class="muted">Dec (Decimal Degrees -90 to +90)</label>
                <input type="number" step="0.000001" id="dec_deg" name="dec_deg" value="{{ old('dec_deg') }}" required>
            </div>
        </div>
        <div id="coord-feedback" class="feedback-warn">Enter RA (HH:MM:SS) and Dec (±DD:MM:SS) to auto-convert to J2000 degrees.</div>

        <hr style="border-color:var(--border); margin:1.25rem 0;">

        <div class="form-grid">
            <div>
                <label class="muted">Single Exposure (seconds)</label>
                <input type="number" name="exposure_sec" value="{{ old('exposure_sec', 300) }}" min="1" max="7200" required>
            </div>
            <div>
                <label class="muted">Subframes Count</label>
                <input type="number" name="subframes_count" value="{{ old('subframes_count', 10) }}" min="1" max="200" required>
            </div>
            <div>
                <label class="muted">Optional Schedule Window Start ({{ $observatory->timezone }})</label>
                <input type="datetime-local" name="scheduled_start" value="{{ old('scheduled_start') }}">
            </div>
        </div>

        <div style="margin-top:1rem;">
            <label class="muted">Scientific Notes</label>
            <textarea name="notes" rows="3" placeholder="Guiding, dithering or moon-phase constraints...">{{ old('notes') }}</textarea>
        </div>

        <div style="margin-top:1.25rem; display:flex; gap:0.75rem;">
            <button type="submit" class="btn">Submit Observation Request</button>
            <a href="{{ route('observations.index') }}" class="btn" style="background:#1e293b; color:var(--text);">Cancel</a>
        </div>
    </form>
</div>
@endsection