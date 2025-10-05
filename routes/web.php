<?php

use App\Livewire\Users\Index;
use App\Livewire\Users\Create;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Livewire\Services\Index as ServicesIndex;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/users', Index::class)->name('users.index');
    Route::get('/users/create', Create::class)->name('users.create');
    Route::get('/users/{user}/edit', \App\Livewire\Users\Edit::class)->name('users.edit');

});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/services', ServicesIndex::class)->name('services.index');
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
