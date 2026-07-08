<?php

use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProfileController;
use App\Contracts\Repositories\PlayerRepositoryInterface;
use App\Livewire\PlayersIndex;
use App\Livewire\UserPermissions;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (PlayerRepositoryInterface $playerRepository) {
    return view('dashboard', [
        'playersCount' => $playerRepository->countPlayers(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/players', PlayersIndex::class)->name('players.index');
    Route::get('/players/{player}', [PlayerController::class, 'show'])->name('players.show');

    Route::get('/admin/user-permissions', UserPermissions::class)
        ->name('admin.user-permissions')
        ->middleware('can:manage-user-permissions');
});

require __DIR__.'/auth.php';
