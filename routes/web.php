<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, FactureController};





// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protection des routes de facturation
Route::middleware(['auth'])->group(function () {
    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('/factures/creer', [FactureController::class, 'create'])->name('factures.create');
    Route::post('/factures/store', [FactureController::class, 'store'])->name('factures.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [FactureController::class, 'index'])->name('admin.admin');
    Route::get('/admin/factures/{id}', [FactureController::class, 'show'])->name('factures.show');
    Route::post('/facture/store', [FactureController::class, 'store'])->name('facture.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::delete('/factures/{id}', [FactureController::class, 'destroy'])->name('factures.destroy');
