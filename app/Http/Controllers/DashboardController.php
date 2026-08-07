<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /*
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['publicMethod']);
    }
    */

    //methode index pour afficher le tableau de bord
     public function index()
    {
        $user = auth()->user();

        // Statistiques pour la vue
        $stats = [
            'alertes_total' => Alerte::count(),
            'alertes_en_cours' => Alerte::enCours()->count(),
            'alertes_aujourdhui' => Alerte::whereDate('date_heure', today())->count(),
            'ambulances_disponibles' => Ambulance::disponible()->count(),
            'ambulances_total' => Ambulance::count(),
            'etudiants_total' => Etudiant::count(),
        ];

        // Rediriger selon le rôle
        switch ($user->role) {
            case 'administrateur':
                return view('dashboard.admin', compact('stats'));

            case 'ambulancier':
                return view('dashboard.ambulancier', compact('stats'));

            case 'etudiant':
            default:
                // Données personnalisées pour l'étudiant connecté
                $etudiant = $user->etudiant;

                $statsEtudiant = [
                    'total'      => 0,
                    'en_cours'   => 0,
                    'terminees'  => 0,
                ];

                $alertesRecentes = collect();

                if ($etudiant) {
                    $statsEtudiant = [
                        'total'     => Alerte::where('etudiant_id', $etudiant->id)->count(),
                        'en_cours'  => Alerte::where('etudiant_id', $etudiant->id)->enCours()->count(),
                        'terminees' => Alerte::where('etudiant_id', $etudiant->id)->terminees()->count(),
                    ];

                    $alertesRecentes = Alerte::where('etudiant_id', $etudiant->id)
                        ->with('ambulance')
                        ->orderBy('date_heure', 'desc')
                        ->limit(5)
                        ->get();
                }

                return view('dashboard.etudiant', compact('stats', 'statsEtudiant', 'alertesRecentes'));
        }
    }


    /**
     * Statistiques du tableau de bord
     */
    public function stats(Request $request)
    {
        $user = $request->user();

        $stats = [
            'alertes' => [
                'total' => Alerte::count(),
                'en_cours' => Alerte::enCours()->count(),
                'terminees' => Alerte::terminees()->count(),
                'aujourdhui' => Alerte::whereDate('date_heure', today())->count(),
                'critiques' => Alerte::where('niveau_urgence', 'critique')
                                     ->enCours()
                                     ->count()
            ],
            'ambulances' => [
                'total' => Ambulance::count(),
                'disponibles' => Ambulance::disponible()->count(),
                'en_service' => Ambulance::enService()->count(),
                'maintenance' => Ambulance::maintenanceRequise()->count()
            ],
            'etudiants' => [
                'total' => Etudiant::count(),
                'inscrits_mois' => Etudiant::whereMonth('created_at', now()->month)->count()
            ]
        ];

        // Statistiques spécifiques pour les ambulanciers
        if ($user->isAmbulancier()) {
            $stats['ambulancier'] = [
                'interventions_totales' => Alerte::where('prise_en_charge_par', $user->id)->count(),
                'interventions_en_cours' => Alerte::where('prise_en_charge_par', $user->id)->enCours()->count(),
                'interventions_terminees' => Alerte::where('prise_en_charge_par', $user->id)->terminees()->count(),
                'temps_moyen_intervention' => $this->getTempsMoyenInterventionAmbulancier($user->id)
            ];
        }

        // Statistiques spécifiques pour les étudiants
        if ($user->isEtudiant() && $user->etudiant) {
            $stats['etudiant'] = [
                'alertes' => Alerte::where('etudiant_id', $user->etudiant->id)->count(),
                'alertes_en_cours' => Alerte::where('etudiant_id', $user->etudiant->id)
                                           ->enCours()
                                           ->count(),
                'derniere_alerte' => Alerte::where('etudiant_id', $user->etudiant->id)
                                          ->latest()
                                          ->first()
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Activité récente
     */
    public function activiteRecente(Request $request)
    {
        $limit = $request->input('limit', 10);

        $activites = Alerte::with(['etudiant.user', 'ambulance.chauffeur'])
                          ->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get()
                          ->map(function ($alerte) {
                              return [
                                  'type' => 'alerte',
                                  'message' => "Alerte #{$alerte->id} - {$alerte->etudiant->full_name}",
                                  'statut' => $alerte->statut,
                                  'date' => $alerte->created_at->diffForHumans(),
                                  'timestamp' => $alerte->created_at
                              ];
                          });

        return response()->json([
            'success' => true,
            'data' => $activites
        ]);
    }

    /**
     * Graphiques de données
     */
    public function graphiques(Request $request)
    {
        $periode = $request->input('periode', '7'); // 7, 30, 90 jours
        
        try {
            // Alertes par jour (période sélectionnée)
            $alertesParJour = Alerte::select(DB::raw('DATE(date_heure) as date'), DB::raw('count(*) as total'))
                                   ->whereDate('date_heure', '>=', now()->subDays($periode))
                                   ->groupBy('date')
                                   ->orderBy('date', 'asc')
                                   ->get();

            // S'assurer qu'il y a des données pour chaque jour de la période
            if ($alertesParJour->isEmpty()) {
                // Générer des données vides pour la période
                $dates = [];
                for ($i = $periode - 1; $i >= 0; $i--) {
                    $date = now()->subDays($i)->format('Y-m-d');
                    $dates[] = ['date' => $date, 'total' => 0];
                }
                $alertesParJour = collect($dates);
            }

            // Alertes par statut
            $alertesParStatut = Alerte::select('statut', DB::raw('count(*) as total'))
                                    ->groupBy('statut')
                                    ->get();

            // S'assurer que tous les statuts sont représentés
            $statuts = ['envoyee', 'recue', 'en_route', 'arrivee', 'terminee', 'annulee'];
            $statutsData = [];
            foreach ($statuts as $statut) {
                $found = $alertesParStatut->firstWhere('statut', $statut);
                $statutsData[] = [
                    'statut' => $statut,
                    'total' => $found ? $found->total : 0
                ];
            }
            $alertesParStatut = collect($statutsData);

            return response()->json([
                'success' => true,
                'data' => [
                    'alertes_par_jour' => $alertesParJour,
                    'alertes_par_statut' => $alertesParStatut,
                    'periode' => $periode
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur dans graphiques: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des graphiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Données pour les tableaux du dashboard
     */
    public function dashboardData(Request $request)
    {
        try {
            // Ambulances disponibles
            $ambulancesDisponibles = Ambulance::disponible()
                ->avec('chauffeur')
                ->limit(5)
                ->get();

            // Alertes critiques
            $alertesCritiques = Alerte::where('niveau_urgence', 'critique')
                ->enCours()
                ->with('etudiant')
                ->orderBy('date_heure', 'desc')
                ->limit(5)
                ->get();

            // Statistiques utilisateurs
            $adminsCount = User::administrateurs()->count();
            $ambulanciersCount = User::ambulanciers()->count();
            $etudiantsCount = User::etudiants()->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'ambulances_disponibles' => $ambulancesDisponibles,
                    'alertes_critiques' => $alertesCritiques,
                    'stats' => [
                        'admins' => $adminsCount,
                        'ambulanciers' => $ambulanciersCount,
                        'etudiants' => $etudiantsCount,
                        'total_users' => $adminsCount + $ambulanciersCount + $etudiantsCount
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur dans dashboardData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des données',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getTempsMoyenInterventionAmbulancier($ambulancierId)
    {
        $alertes = Alerte::where('prise_en_charge_par', $ambulancierId)
                        ->where('statut', 'terminee')
                        ->whereNotNull('terminee_at')
                        ->get();

        if ($alertes->isEmpty()) {
            return null;
        }

        $totalMinutes = $alertes->sum(function ($alerte) {
            return $alerte->date_heure->diffInMinutes($alerte->terminee_at);
        });

        return round($totalMinutes / $alertes->count(), 2);
    }
}
