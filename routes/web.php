<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ManuelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Routes protégées par auth
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Clients
    Route::resource('clients', ClientController::class);

    // Produits
    Route::resource('produits', ProduitController::class);

    // Factures
    Route::resource('factures', FactureController::class);
    Route::get('factures/{facture}/pdf', [FactureController::class, 'generatePdf'])->name('factures.pdf');
    Route::post('factures/{facture}/dupliquer', [FactureController::class, 'dupliquer'])->name('factures.dupliquer');
    Route::patch('factures/{facture}/statut', [FactureController::class, 'changerStatut'])->name('factures.statut');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/click', [NotificationController::class, 'click'])->name('notifications.click');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Manuel utilisateur (admin uniquement)
    Route::middleware('admin.only')->group(function () {
        Route::get('/manuel', [ManuelController::class, 'index'])->name('manuel.index');
        Route::get('/manuel/download', [ManuelController::class, 'download'])->name('manuel.download');
    });

    // Administration : une permission par écran
    Route::resource('users', UserController::class)->except(['show'])->middleware('can:gerer-utilisateurs');
    Route::resource('roles', RoleController::class)->except(['show'])->middleware('can:gerer-roles');
    Route::get('/historique', [HistoriqueController::class, 'index'])
        ->middleware('can:voir-historique')->name('historique.index');
});

require __DIR__.'/auth.php';
