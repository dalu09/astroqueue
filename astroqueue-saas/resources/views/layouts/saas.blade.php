<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroQueue SaaS — {{ $observatory->name ?? 'Observatory Control' }}</title>
    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
</head>
<body>
<header class="topbar">
    <div class="nav-links">
        <a href="{{ route('dashboard') }}" class="brand">AstroQueue SaaS</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('observations.index') }}">Observation Queue</a>
        <a href="{{ route('observations.create') }}">+ New Request</a>
    </div>

    <form method="POST" action="{{ route('demo.switch-user') }}" style="display:flex; gap:0.5rem; align-items:center;">
        @csrf
        <span class="muted">Active Tenant:</span>
        <select name="user_id" onchange="this.form.submit()" style="width:auto;">
            @foreach($demoUsers ?? [] as $demoUser)
                <option value="{{ $demoUser->id }}" @selected(auth()->id() === $demoUser->id)>
                    {{ $demoUser->observatory->name }} — {{ $demoUser->name }} ({{ $demoUser->role->value }})
                </option>
            @endforeach
        </select>
    </form>
</header>

<main class="container">
    @if(session('status'))
        <div class="alert-ok">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-err">
            <ul style="margin:0; padding-left:1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>