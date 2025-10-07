<?php

use App\Livewire\Users\Index;
use App\Livewire\Users\Create;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Services\Index as ServicesIndex;
use App\Livewire\Services\Create as ServicesCreate;
use App\Livewire\Services\Edit as ServicesEdit;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\carcontroller;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\problemsController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

// RUTAS PARA ADMINISTRADORES
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/users', Index::class)->name('users.index');
    Route::get('/users/create', Create::class)->name('users.create');
    Route::get('/users/{user}/edit', \App\Livewire\Users\Edit::class)->name('users.edit');
    
    Route::get('/dashboard',  [DashboardController::class, 'admin'])->name('dashboard');
    
    // Servicios - Gestión Admin
    Route::get('/services', ServicesIndex::class)->name('services.index');
    Route::get('/services/create', ServicesCreate::class)->name('services.create');
    Route::get('/services/{service}/edit', ServicesEdit::class)->name('services.edit');
    Route::delete('/services/{id}', [App\Http\Controllers\serviceController::class, 'destroy'])->name('services.destroy');
    
    // Diagnósticos - Gestión Admin
    Route::get('/admin/diagnostics', [App\Http\Controllers\diagnosticsController::class, 'mechanicIndex'])->name('admin.diagnostics');
    Route::get('/diagnostics/create/{service_id}', [App\Http\Controllers\diagnosticsController::class, 'create'])->name('diagnostics.create');
    Route::post('/diagnostics', [App\Http\Controllers\diagnosticsController::class, 'store'])->name('diagnostics.store');
    Route::get('/diagnostics/{id}/edit', [App\Http\Controllers\diagnosticsController::class, 'edit'])->name('diagnostics.edit');
    Route::put('/diagnostics/{id}', [App\Http\Controllers\diagnosticsController::class, 'update'])->name('diagnostics.update');
});

// RUTAS PARA USUARIOS (CLIENTES)
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'user'])->name('user.dashboard');
    
    // Gestión de vehículos
    Route::get('/user/vehicles', \App\Livewire\Vehicles\Index::class)->name('user.vehicles');
    Route::get('/user/vehicles/create', [carcontroller::class, 'create'])->name('user.vehicles.create');
    Route::post('/user/vehicles', [carcontroller::class, 'store'])->name('user.vehicles.store');
    Route::get('/user/vehicles/{id}/edit', [carcontroller::class, 'edit'])->name('user.vehicles.edit');
    Route::put('/user/vehicles/{id}', [carcontroller::class, 'update'])->name('user.vehicles.update');
    Route::delete('/user/vehicles/{id}', [carcontroller::class, 'destroy'])->name('user.vehicles.destroy');

    // Solicitar servicios
    Route::get('/user/services/request', [serviceController::class, 'create'])->name('user.services.request');
    Route::post('/user/services/request', [serviceController::class, 'store'])->name('user.services.store');
    Route::post('/user/services/{service}/problems', [problemsController::class, 'store'])->name('user.services.problems.store');

    // Ver diagnósticos
    Route::get('/user/diagnostics', [App\Http\Controllers\diagnosticsController::class, 'userDiagnostics'])->name('diagnostics.user');
});

// RUTAS PARA MECÁNICOS
Route::middleware(['auth', 'verified', 'role:mechanic'])->group(function () {
    Route::get('/mechanic/dashboard', [DashboardController::class, 'mechanic'])->name('mechanic.dashboard');
    
    // Gestión de servicios asignados
    Route::get('/mechanic/services', [App\Http\Controllers\serviceController::class, 'mechanicServices'])->name('mechanic.services');
    
    // Gestión de diagnósticos
    Route::get('/mechanic/diagnostics', [App\Http\Controllers\diagnosticsController::class, 'mechanicIndex'])->name('mechanic.diagnostics');
    Route::get('/diagnostics/create/{service_id}', [App\Http\Controllers\diagnosticsController::class, 'create'])->name('diagnostics.create');
    Route::post('/diagnostics', [App\Http\Controllers\diagnosticsController::class, 'store'])->name('diagnostics.store');
    Route::get('/diagnostics/{id}/edit', [App\Http\Controllers\diagnosticsController::class, 'edit'])->name('diagnostics.edit');
    Route::put('/diagnostics/{id}', [App\Http\Controllers\diagnosticsController::class, 'update'])->name('diagnostics.update');
});







Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});




require __DIR__.'/auth.php';
