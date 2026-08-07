<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Routes d'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::get('/verify-token', [AuthController::class, 'verifyToken'])->middleware('auth:sanctum');

// Routes protégées
Route::middleware(['auth:sanctum'])->group(function () {

    // Routes Étudiants
    Route::prefix('etudiants')->group(function () {
        Route::get('/', [EtudiantController::class, 'index']);
        Route::post('/', [EtudiantController::class, 'store']);
        Route::get('/statistiques', [EtudiantController::class, 'statistiques']);
        Route::get('/{id}', [EtudiantController::class, 'show']);
        Route::put('/{id}', [EtudiantController::class, 'update']);
        Route::delete('/{id}', [EtudiantController::class, 'destroy']);
    });

    // Routes Ambulances
    Route::prefix('ambulances')->group(function () {
        Route::get('/', [AmbulanceController::class, 'index']);
        Route::get('/disponibles', [AmbulanceController::class, 'disponibles']);
        Route::post('/', [AmbulanceController::class, 'store']);
        Route::get('/statistiques', [AmbulanceController::class, 'statistiques']);
        Route::get('/{id}', [AmbulanceController::class, 'show']);
        Route::put('/{id}', [AmbulanceController::class, 'update']);
        Route::put('/{id}/statut', [AmbulanceController::class, 'updateStatut']);
        Route::delete('/{id}', [AmbulanceController::class, 'destroy']);
    });

    // Routes Alertes
    Route::prefix('alertes')->group(function () {
        Route::get('/', [AlerteController::class, 'index']);
        Route::post('/', [AlerteController::class, 'store']);
        Route::get('/en-cours', [AlerteController::class, 'enCours']);
        Route::get('/historique', [AlerteController::class, 'historique']);
        Route::get('/statistiques', [AlerteController::class, 'statistiques']);
        Route::get('/{id}', [AlerteController::class, 'show']);
        Route::put('/{id}/statut', [AlerteController::class, 'updateStatut']);
    });

    // Routes Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', [DashboardController::class, 'stats']);
        Route::get('/activite-recente', [DashboardController::class, 'activiteRecente']);
        Route::get('/graphiques', [DashboardController::class, 'graphiques']);
    });
});