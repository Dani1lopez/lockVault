<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VaultEntryController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::resource('vault', VaultEntryController::class)->names([
        'index' => 'vault.index',
        'create' => 'vault.create',
        'store' => 'vault.store',
        'edit' => 'vault.edit',
        'update' => 'vault.update',
        'destroy' => 'vault.destroy',
    ])->except(['show']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
