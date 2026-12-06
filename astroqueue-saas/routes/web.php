<?php

use App\Http\Controllers\Api\ObservationApiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObservationRequestController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Acceso rápido de demostración para cambiar entre Tenants / Usuarios
Route::get('/', function () {
    if (!Auth::check()) {
        $defaultUser = User::where('email', 'lucia@andes-obs.org')->first();
        if ($defaultUser) {
            Auth::login($defaultUser);
        }
    }
    return redirect()->route('dashboard');
});

Route::post('/demo/switch-user', function (Request $request) {
    $user = User::findOrFail($request->integer('user_id'));
    Auth::login($user);
    return redirect()->route('dashboard')->with('status', "Switched tenant session to {$user->observatory->name} ({$user->name})");
})->name('demo.switch-user');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/observations', [ObservationRequestController::class, 'index'])->name('observations.index');
    Route::get('/observations/create', [ObservationRequestController::class, 'create'])->name('observations.create');
    Route::post('/observations', [ObservationRequestController::class, 'store'])->name('observations.store');
    Route::patch('/observations/{observation}/status', [ObservationRequestController::class, 'updateStatus'])
        ->name('observations.update-status');

    // API REST interna consumida por TypeScript (fetch tipado)
    Route::prefix('api/internal')->name('api.internal.')->group(function () {
        Route::get('/observations', [ObservationApiController::class, 'index'])->name('observations.index');
        Route::get('/timeline', [ObservationApiController::class, 'timeline'])->name('observations.timeline');
    });
});