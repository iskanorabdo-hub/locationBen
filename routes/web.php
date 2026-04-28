<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;

// Page d'accueil → Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Véhicules (CRUD complet)
Route::resource('vehicules', VehiculeController::class);


// Clients (CRUD complet)
Route::resource('clients', ClientController::class);

// Réservations (CRUD + actions)
Route::resource('reservations', ReservationController::class);
Route::patch('reservations/{reservation}/confirmer', [ReservationController::class, 'confirmer'])->name('reservations.confirmer');
Route::patch('reservations/{reservation}/terminer',  [ReservationController::class, 'terminer'])->name('reservations.terminer');

// Paiements
Route::get('paiements', [PaiementController::class, 'index'])->name('paiements.index');
Route::get('paiements/creer/{reservation}', [PaiementController::class, 'create'])->name('paiements.create');
Route::post('paiements', [PaiementController::class, 'store'])->name('paiements.store');
Route::get('paiements/{paiement}', [PaiementController::class, 'show'])->name('paiements.show');