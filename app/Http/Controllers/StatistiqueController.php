<?php
// app/Http/Controllers/StatistiqueController.php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    /**
     * Page des statistiques complètes
     */
    public function index()
    {
        $stats = [
            'alertes' => $this->getAlerteStats(),
            'ambulances' => $this->getAmbulanceStats(),
            'etudiants' => $this->getEtudiantStats(),
            'temps_moyen' => $this->calculerTempsMoyen(),
            'periodes' => $this->getPeriodStats(),
            'top_etudiants' => $this->getTopEtudiants(),
            'top_ambulances' => $this->getTopAmbulances()
        ];

        return view('statistiques', compact('stats'));
    }

    /**
     * Statistiques des alertes (Version SQLite compatible)
     */
    private function getAlerteStats()
    {
        return [
            'total' => Alerte::count(),
            'en_cours' => Alerte::enCours()->count(),
            'terminees' => Alerte::terminees()->count(),
            'annulees' => Alerte::annulees()->count(),
            'aujourdhui' => Alerte::whereDate('date_heure', today())->count(),
            'semaine' => Alerte::whereBetween('date_heure', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'mois' => Alerte::whereMonth('date_heure', now()->month)->count(),
            'par_statut' => Alerte::select('statut', DB::raw('count(*) as total'))
                ->groupBy('statut')
                ->get(),
            'par_niveau' => Alerte::select('niveau_urgence', DB::raw('count(*) as total'))
                ->groupBy('niveau_urgence')
                ->get(),
            // ✅ SQLite compatible
            'par_jour' => Alerte::select(DB::raw('DATE(date_heure) as date'), DB::raw('count(*) as total'))
                ->whereDate('date_heure', '>=', now()->subDays(30))
                ->groupBy(DB::raw('DATE(date_heure)'))
                ->orderBy(DB::raw('DATE(date_heure)'), 'asc')
                ->get(),
            // ✅ SQLite compatible - strftime pour les heures
            'par_heure' => Alerte::select(DB::raw("strftime('%H', date_heure) as heure"), DB::raw('count(*) as total'))
                ->groupBy(DB::raw("strftime('%H', date_heure)"))
                ->orderBy(DB::raw("strftime('%H', date_heure)"), 'asc')
                ->get(),
            // ✅ SQLite compatible - strftime pour les jours
            'par_jour_semaine' => Alerte::select(DB::raw("strftime('%w', date_heure) as jour"), DB::raw('count(*) as total'))
                ->groupBy(DB::raw("strftime('%w', date_heure)"))
                ->orderBy(DB::raw("strftime('%w', date_heure)"), 'asc')
                ->get()
                ->map(function ($item) {
                    $jours = ['0' => 'Dimanche', '1' => 'Lundi', '2' => 'Mardi', '3' => 'Mercredi', '4' => 'Jeudi', '5' => 'Vendredi', '6' => 'Samedi'];
                    $item->jour = $jours[$item->jour] ?? $item->jour;
                    return $item;
                })
        ];
    }

    /**
     * Statistiques des ambulances
     */
    private function getAmbulanceStats()
    {
        return [
            'total' => Ambulance::count(),
            'disponibles' => Ambulance::disponible()->count(),
            'en_service' => Ambulance::enService()->count(),
            'hors_service' => Ambulance::where('statut', 'hors_service')->count(),
            'maintenance' => Ambulance::where('statut', 'en_maintenance')->count(),
            'avec_chauffeur' => Ambulance::whereNotNull('chauffeur_id')->count(),
            'sans_chauffeur' => Ambulance::whereNull('chauffeur_id')->count(),
            'par_statut' => Ambulance::select('statut', DB::raw('count(*) as total'))
                ->groupBy('statut')
                ->get(),
            'kilometrage_moyen' => Ambulance::avg('kilometrage'),
            'total_kilometrage' => Ambulance::sum('kilometrage')
        ];
    }

    /**
     * Statistiques des étudiants
     */
    private function getEtudiantStats()
    {
        return [
            'total' => Etudiant::count(),
            'par_classe' => Etudiant::select('classe', DB::raw('count(*) as total'))
                ->whereNotNull('classe')
                ->groupBy('classe')
                ->orderBy('classe', 'asc')
                ->get(),
            'par_filiere' => Etudiant::select('filiere', DB::raw('count(*) as total'))
                ->whereNotNull('filiere')
                ->groupBy('filiere')
                ->orderBy('total', 'desc')
                ->get(),
            'inscrits_mois' => Etudiant::whereMonth('created_at', now()->month)->count(),
            'inscrits_annee' => Etudiant::whereYear('created_at', now()->year)->count()
        ];
    }

    /**
     * Calculer le temps moyen d'intervention
     */
    private function calculerTempsMoyen()
    {
        $alertes = Alerte::whereNotNull('terminee_at')
            ->whereNotNull('prise_en_charge_at')
            ->get();

        if ($alertes->isEmpty()) {
            return null;
        }

        $temps_reponse = $alertes->average(function ($alerte) {
            return $alerte->date_heure->diffInMinutes($alerte->prise_en_charge_at);
        });

        $temps_intervention = $alertes->average(function ($alerte) {
            return $alerte->date_heure->diffInMinutes($alerte->terminee_at);
        });

        return [
            'reponse' => round($temps_reponse, 2),
            'intervention' => round($temps_intervention, 2),
            'total' => round($temps_intervention - $temps_reponse, 2),
            'nombre' => $alertes->count()
        ];
    }

    /**
     * Statistiques par période (SQLite compatible)
     */
    private function getPeriodStats()
    {
        return [
            // ✅ SQLite compatible - strftime pour les mois
            'par_mois' => Alerte::select(DB::raw("strftime('%Y-%m', date_heure) as mois"), DB::raw('count(*) as total'))
                ->groupBy(DB::raw("strftime('%Y-%m', date_heure)"))
                ->orderBy(DB::raw("strftime('%Y-%m', date_heure)"), 'desc')
                ->limit(12)
                ->get(),
            // ✅ SQLite compatible - strftime pour les années
            'par_annee' => Alerte::select(DB::raw("strftime('%Y', date_heure) as annee"), DB::raw('count(*) as total'))
                ->groupBy(DB::raw("strftime('%Y', date_heure)"))
                ->orderBy(DB::raw("strftime('%Y', date_heure)"), 'desc')
                ->get()
        ];
    }

    /**
     * Top étudiants avec le plus d'alertes
     */
    private function getTopEtudiants()
    {
        return Alerte::select('etudiant_id', DB::raw('count(*) as total'))
            ->with('etudiant')
            ->groupBy('etudiant_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $etudiant = $item->etudiant;
                return [
                    'nom' => $etudiant ? $etudiant->full_name : 'Inconnu',
                    'code' => $etudiant ? $etudiant->code_permanent : '---',
                    'total' => $item->total
                ];
            });
    }

    /**
     * Top ambulances les plus utilisées
     */
    private function getTopAmbulances()
    {
        return Alerte::whereNotNull('ambulance_id')
            ->select('ambulance_id', DB::raw('count(*) as total'))
            ->with('ambulance')
            ->groupBy('ambulance_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $ambulance = $item->ambulance;
                return [
                    'immatriculation' => $ambulance ? $ambulance->immatriculation : 'Inconnue',
                    'marque' => $ambulance ? $ambulance->marque : '---',
                    'modele' => $ambulance ? $ambulance->modele : '---',
                    'total' => $item->total
                ];
            });
    }

    /**
     * API pour les graphiques (données JSON)
     */
    public function chartData()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'alertes_par_jour' => $this->getAlerteStats()['par_jour'],
                'alertes_par_statut' => $this->getAlerteStats()['par_statut'],
                'alertes_par_niveau' => $this->getAlerteStats()['par_niveau'],
                'ambulances_par_statut' => $this->getAmbulanceStats()['par_statut'],
                'etudiants_par_classe' => $this->getEtudiantStats()['par_classe']
            ]
        ]);
    }

    /**
     * Exporter les statistiques en PDF
     */
    public function exportPDF()
    {
        return redirect()->back()->with('info', 'Export PDF en cours de développement');
    }

    /**
     * Exporter les statistiques en Excel
     */
    public function exportExcel()
    {
        return redirect()->back()->with('info', 'Export Excel en cours de développement');
    }
}