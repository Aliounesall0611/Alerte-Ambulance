<?php
// app/Http/Controllers/Web/HomeController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Afficher la page d'accueil
     */
    public function index()
    {
        // Si l'utilisateur est connecté, rediriger vers le dashboard
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        // Statistiques pour la page d'accueil
        $stats = [
            'alertes_total' => Alerte::count(),
            'alertes_aujourdhui' => Alerte::whereDate('date_heure', today())->count(),
            'ambulances_disponibles' => Ambulance::disponible()->count(),
            'etudiants_total' => Etudiant::count(),
            'dernieres_alertes' => Alerte::with(['etudiant'])
                ->orderBy('date_heure', 'desc')
                ->limit(5)
                ->get(),
            'ambulances' => Ambulance::with('chauffeur')
                ->limit(3)
                ->get()
        ];

        return view('home', compact('stats'));
    }
}