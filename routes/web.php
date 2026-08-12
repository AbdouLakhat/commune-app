<?php

use App\Http\Controllers\EquipementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\CarteController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\UtilisateurController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('zones', ZoneController::class)
    ->except(['index', 'show'])
    ->middleware(['auth', 'role:agent,admin']);

Route::resource('zones', ZoneController::class)
    ->only(['index', 'show'])
    ->middleware('auth');

Route::resource('equipements', EquipementController::class)
    ->except(['index', 'show'])
    ->middleware(['auth', 'role:agent,admin']);

Route::resource('equipements', EquipementController::class)
    ->only(['index', 'show'])
    ->middleware('auth');
Route::resource('signalements', SignalementController::class)->middleware('auth');
Route::get('/carte', [CarteController::class, 'index'])->middleware('auth')->name('carte.index');
Route::get('/historiques', [HistoriqueController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('historiques.index');
Route::get('/utilisateurs', [UtilisateurController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('utilisateurs.index');

Route::patch('/utilisateurs/{user}/role', [UtilisateurController::class, 'updateRole'])
    ->middleware(['auth', 'role:admin'])
    ->name('utilisateurs.updateRole');
require __DIR__.'/auth.php';
