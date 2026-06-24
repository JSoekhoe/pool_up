<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\RoundController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Beveiligde routes (ingelogde gebruikers)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard (alleen zichtbaar als gebruiker NIET in lobby zit)
    Route::middleware(['check.lobby'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lobby routes
    Route::get('/lobbies', [LobbyController::class, 'index'])->name('lobbies.index');
    Route::get('/lobbies/create', [LobbyController::class, 'create'])->name('lobbies.create');   // toont form
    Route::post('/lobbies', [LobbyController::class, 'store'])->name('lobbies.store');          // maakt lobby
    Route::get('/lobbies/join', [LobbyController::class, 'joinForm'])->name('lobbies.joinForm');
    Route::post('/lobbies/join', [LobbyController::class, 'join'])->name('lobbies.join');       // join lobby
    Route::delete('/lobbies/leave', [LobbyController::class, 'leave'])->name('lobbies.leave');  // leave lobby
    Route::get('/lobbies/{lobby}', [LobbyController::class, 'show'])->name('lobbies.show');
    Route::post('/lobbies/{lobby}/start-round', [LobbyController::class, 'startRound'])->name('lobbies.startRound');

    // Round routes
    Route::get('/rounds/{round}', [RoundController::class, 'show'])->name('rounds.show');
    Route::post('/rounds/{round}/winner', [RoundController::class, 'setWinner'])->name('rounds.setWinner');

    // Profiel routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
