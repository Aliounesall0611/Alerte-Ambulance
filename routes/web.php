<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\AmbulancierController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\Auth\AuthController;  // ← AJOUTER

// ===== PAGE D'ACCUEIL =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== ROUTES D'AUTHENTIFICATION =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ===== ROUTES PROTÉGÉES =====
Route::middleware(['auth', 'no.cache'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::get('/dashboard/graphiques', [DashboardController::class, 'graphiques'])->name('dashboard.graphiques');
    Route::get('/dashboard/data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');
    Route::get('/dashboard/activite-recente', [DashboardController::class, 'activiteRecente'])->name('dashboard.activite-recente');

    // Alertes
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::get('/', [AlerteController::class, 'index'])->name('index');
        Route::get('/creer', [AlerteController::class, 'create'])->name('create')->middleware('role:etudiant,administrateur');
        Route::post('/', [AlerteController::class, 'store'])->name('store')->middleware('role:etudiant,administrateur');
        Route::get('/historique', [AlerteController::class, 'historique'])->name('historique');
        Route::get('/en-cours', [AlerteController::class, 'enCours'])->name('en-cours')->middleware('role:ambulancier,administrateur');
        Route::get('/{id}', [AlerteController::class, 'show'])->name('show')->whereNumber('id');

        Route::post('/{id}/accept', [AlerteController::class, 'accept'])->name('accept')->middleware('role:ambulancier');
        Route::post('/{id}/start', [AlerteController::class, 'start'])->name('start')->middleware('role:ambulancier');
        Route::post('/{id}/arrive', [AlerteController::class, 'arrive'])->name('arrive')->middleware('role:ambulancier');
        Route::post('/{id}/complete', [AlerteController::class, 'complete'])->name('complete')->middleware('role:ambulancier');
        Route::post('/{id}/cancel', [AlerteController::class, 'cancel'])->name('cancel');
    });

    //intervention
    Route::prefix('interventions')
    ->name('interventions.')
    ->middleware('role:ambulancier,administrateur')
    ->group(function () {

            Route::get(
    '/',
    [InterventionController::class, 'index']
)->name('index');

        Route::post(
            '/{intervention}/accepter',
            [InterventionController::class, 'accepter']
        )->name('accepter');

        Route::post(
            '/{intervention}/refuser',
            [InterventionController::class, 'refuser']
        )->name('refuser');

        Route::post(
            '/{intervention}/demarrer',
            [InterventionController::class, 'demarrer']
        )->name('demarrer');

        Route::post(
            '/{intervention}/arriver',
            [InterventionController::class, 'arriverSurPlace']
        )->name('arriver');

        Route::post(
            '/{intervention}/prise-en-charge',
            [InterventionController::class, 'prendreEnCharge']
        )->name('prise-en-charge');

        Route::post(
            '/{intervention}/transport',
            [InterventionController::class, 'commencerTransport']
        )->name('transport');

        Route::post(
            '/{intervention}/terminer',
            [InterventionController::class, 'terminer']
        )->name('terminer');

        Route::post(
            '/{intervention}/annuler',
            [InterventionController::class, 'annuler']
        )->name('annuler');
    });

    // Ambulances
    Route::prefix('ambulances')->name('ambulances.')->group(function () {
        Route::get('/', [AmbulanceController::class, 'index'])->name('index');
        Route::get('/create', [AmbulanceController::class, 'create'])->name('create')->middleware('role:administrateur');
        Route::get('/{id}', [AmbulanceController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AmbulanceController::class, 'edit'])->name('edit')->middleware('role:administrateur');
        Route::put('/{id}', [AmbulanceController::class, 'update'])->name('update')->middleware('role:administrateur');
        Route::post('/', [AmbulanceController::class, 'store'])->name('store')->middleware('role:administrateur');
        Route::delete('/{id}', [AmbulanceController::class, 'destroy'])->name('destroy')->middleware('role:administrateur');
    });

    // Ambulanciers
    Route::prefix('ambulanciers')->name('ambulanciers.')->group(function () {
    Route::get('/', [AmbulancierController::class, 'index'])->name('index')->middleware('role:administrateur');
    Route::get('/create', [AmbulancierController::class, 'create'])->name('create')->middleware('role:administrateur');
    Route::get('/{id}', [AmbulancierController::class, 'show'])->name('show')->middleware('role:administrateur');  // ✅ AJOUTÉ
    Route::get('/{id}/edit', [AmbulancierController::class, 'edit'])->name('edit')->middleware('role:administrateur');  // ✅ AJOUTÉ
    Route::put('/{id}', [AmbulancierController::class, 'update'])->name('update')->middleware('role:administrateur');
    Route::post('/', [AmbulancierController::class, 'store'])->name('store')->middleware('role:administrateur');
    Route::post('/{id}/toggle', [AmbulancierController::class, 'toggleActive'])->name('toggle')->middleware('role:administrateur');
    Route::delete('/{id}', [AmbulancierController::class, 'destroy'])->name('destroy')->middleware('role:administrateur');
    });

    // Étudiants
    Route::prefix('etudiants')->name('etudiants.')->group(function () {
        Route::get('/', [EtudiantController::class, 'index'])->name('index')->middleware('role:administrateur');
         Route::get('/create', [EtudiantController::class, 'create'])->name('create')->middleware('role:administrateur');
        Route::get('/{id}', [EtudiantController::class, 'show'])->name('show')->middleware('role:administrateur');
        Route::get('/{id}/edit', [EtudiantController::class, 'edit'])->name('edit')->middleware('role:administrateur');
        Route::put('/{id}', [EtudiantController::class, 'update'])->name('update')->middleware('role:administrateur');
        Route::post('/', [EtudiantController::class, 'store'])->name('store')->middleware('role:administrateur');
        Route::delete('/{id}', [EtudiantController::class, 'destroy'])->name('destroy')->middleware('role:administrateur');
    });

    // Profil
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::post('/profil/password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::put('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::put('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/clear-read', [NotificationController::class, 'clearRead'])->name('clear-read');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
    });

    // Statistiques
    Route::prefix('statistiques')->name('statistiques.')->group(function () {
        Route::get('/', [StatistiqueController::class, 'index'])->name('index')->middleware('role:administrateur');
        Route::get('/chart-data', [StatistiqueController::class, 'chartData'])->name('chart-data')->middleware('role:administrateur');
        Route::get('/export-pdf', [StatistiqueController::class, 'exportPDF'])->name('export-pdf')->middleware('role:administrateur');
        Route::get('/export-excel', [StatistiqueController::class, 'exportExcel'])->name('export-excel')->middleware('role:administrateur');
    });
});

// ===== FALLBACK =====
Route::fallback(function () {
    return redirect()->route('home');
});