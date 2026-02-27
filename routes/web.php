<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Livewire\Volt\Volt;

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\OverzichtAllergenenController;
use App\Http\Controllers\LeverancierController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/allergeen', [AllergeenController::class, 'index'])->name('allergeen.index');
Route::get('/allergeen/create', [AllergeenController::class, 'create'])->name('allergeen.create');
Route::post('/allergeen', [AllergeenController::class, 'store'])->name('allergeen.store');
Route::get('/allergeen/{id}/edit', [AllergeenController::class, 'edit'])->name('allergeen.edit');
Route::put('/allergeen/{id}', [AllergeenController::class, 'update'])->name('allergeen.update');
Route::delete('/allergeen/{id}', [AllergeenController::class, 'destroy'])->name('allergeen.destroy');

Route::get('/overzicht-allergenen', [OverzichtAllergenenController::class, 'index'])
    ->name('overzicht-allergenen.index');

Route::get(
    '/overzicht-allergenen/leverancier/{productId}',
    [OverzichtAllergenenController::class, 'showLeverancier']
)->name('overzicht-allergenen.leverancier');

Route::middleware(['auth'])->group(function () {

    Route::get('/manager', function () {
        return view('manager.home');
    })->name('manager.home');

    Route::get('/leveranciers', [LeverancierController::class, 'index'])
        ->name('leveranciers.index');

    Route::get('/leveranciers/{id}', [LeverancierController::class, 'show'])
        ->name('leveranciers.show');

    Route::get('/leveranciers/{id}/edit', [LeverancierController::class, 'edit'])
        ->name('leveranciers.edit');

    Route::put('/leveranciers/{id}', [LeverancierController::class, 'update'])
        ->name('leveranciers.update');
    Route::post('/leveranciers/{id}', [LeverancierController::class, 'update']);
});

/*
|--------------------------------------------------------------------------
| Stored procedures uitvoeren (DEV ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/run-sql', function () {
    $sql = file_get_contents(base_path('database/stored_procedures.sql'));
    DB::unprepared($sql);
    return 'Stored procedures executed';
});

/*
|--------------------------------------------------------------------------
| Dashboard & Settings (Livewire / Volt)
|--------------------------------------------------------------------------
*/
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
