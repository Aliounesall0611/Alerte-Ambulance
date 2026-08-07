<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use App\Events\NouvelleAlerteEvent;
use App\Events\StatutAlerteChangeEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AlerteController extends Controller
{
    /**
     * Afficher la liste des alertes (VUE WEB)
     */
    public function index(Request $request)
    {
        $query = Alerte::with(['etudiant.user', 'ambulance', 'priseEnChargePar']);

        // Filtres
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->has('niveau_urgence')) {
            $query->where('niveau_urgence', $request->niveau_urgence);
        }

        if ($request->has('date_debut')) {
            $query->whereDate('date_heure', '>=', $request->date_debut);
        }

        if ($request->has('date_fin')) {
            $query->whereDate('date_heure', '<=', $request->date_fin);
        }

        // Filtrer par rôle
        $user = auth()->user();
        if ($user->isEtudiant()) {
            $query->where('etudiant_id', $user->etudiant->id);
        } elseif ($user->isAmbulancier()) {
            $query->where('prise_en_charge_par', $user->id);
        }

        $alertes = $query->orderBy('date_heure', 'desc')->paginate(15);

        // Statistiques pour la vue
        $stats = [
            'total' => Alerte::count(),
            'en_cours' => Alerte::enCours()->count(),
            'terminees' => Alerte::terminees()->count(),
            'annulees' => Alerte::annulees()->count(),
            'aujourdhui' => Alerte::whereDate('date_heure', today())->count(),
        ];

        return view('alertes.index', compact('alertes', 'stats'));
    }

    /**
     * Formulaire de création (VUE WEB)
     */
    public function create()
    {
        $ambulances = Ambulance::disponible()->get();
        $user = auth()->user();
        
        // Pour les admins, fournir la liste des étudiants
        $etudiants = null;
        if ($user->isAdmin()) {
            $etudiants = Etudiant::with('user')->get();
        }
        
        return view('alertes.create', compact('ambulances', 'etudiants'));
    }

    /**
     * Créer une alerte (VUE WEB - Redirection)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description_etat' => 'required|string|min:10|max:1000',
            'localisation' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'premiers_soins' => 'nullable|string|max:500',
            'niveau_urgence' => 'sometimes|in:normale,elevee,critique',
            'ambulance_id' => 'nullable|exists:ambulances,id',
            'telephone_contact' => 'nullable|string|max:20',
            'point_rdv' => 'nullable|string|max:255',
            // Champs supplémentaires pour les admins
            'etudiant_id' => 'nullable|exists:etudiants,id',
            'nom_patient' => 'nullable|string|max:100',
            'prenom_patient' => 'nullable|string|max:100',
            'email_contact' => 'nullable|email|max:255'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = auth()->user();

            // Permettre aux admins et étudiants de créer des alertes
            if (!$user->isEtudiant() && !$user->isAdmin()) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Seuls les étudiants et administrateurs peuvent créer une alerte.',
                    ], 403);
                }

                return back()
                    ->withErrors(['error' => 'Vous devez être un étudiant ou administrateur pour créer une alerte'])
                    ->withInput();
            }

            // Gestion de l'étudiant associé
            $etudiantId = null;
            
            if ($user->isEtudiant()) {
                // Pour les étudiants, utiliser leur propre profil
                if (!$user->etudiant) {
                    $nameParts = preg_split('/\s+/', trim($user->name), 2);
                    $prenom = $nameParts[0] ?? 'Étudiant';
                    $nom = $nameParts[1] ?? 'Inconnu';

                    $user->etudiant()->create([
                        'user_id' => $user->id,
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'code_permanent' => 'AUTO' . $user->id,
                        'telephone' => $user->telephone,
                        'email' => $user->email,
                    ]);
                    $user->load('etudiant');
                }
                
                $etudiantId = $user->etudiant->id;

                // Vérifier les alertes en cours pour les étudiants
                $alertesEnCours = Alerte::where('etudiant_id', $etudiantId)
                                        ->enCours()
                                        ->count();

                if ($alertesEnCours >= 2) {
                    if ($request->expectsJson() || $request->is('api/*')) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vous avez déjà des alertes en cours. Attendez qu\'elles soient terminées.',
                        ], 422);
                    }

                    return back()
                        ->withErrors(['error' => 'Vous avez déjà des alertes en cours. Attendez qu\'elles soient terminées.'])
                        ->withInput();
                }
            } elseif ($user->isAdmin()) {
                // Pour les admins, permettre de sélectionner un étudiant ou créer un profil temporaire
                if ($request->filled('etudiant_id')) {
                    $etudiant = Etudiant::find($request->etudiant_id);
                    if ($etudiant) {
                        $etudiantId = $etudiant->id;
                    }
                } elseif ($request->filled('nom_patient') && $request->filled('prenom_patient')) {
                    // Créer un profil patient temporaire pour l'admin
                    $nom = strtoupper(trim($request->nom_patient));
                    $prenom = ucfirst(strtolower(trim($request->prenom_patient)));
                    
                    $etudiant = Etudiant::create([
                        'user_id' => $user->id, // Associé à l'admin pour le suivi
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'code_permanent' => 'ADMIN' . time() . rand(100, 999),
                        'telephone' => $request->telephone_contact ?? $user->telephone,
                        'email' => $request->email_contact ?? null,
                    ]);
                    
                    $etudiantId = $etudiant->id;
                } else {
                    // Si aucun étudiant n'est spécifié, utiliser le premier étudiant disponible ou créer un profil par défaut
                    $etudiant = Etudiant::first();
                    if (!$etudiant) {
                        return back()
                            ->withErrors(['error' => 'Aucun étudiant disponible. Veuillez spécifier un patient.'])
                            ->withInput();
                    }
                    $etudiantId = $etudiant->id;
                }
            }

            DB::beginTransaction();

            $alerte = Alerte::create([
                'etudiant_id' => $etudiantId,
                'description_etat' => $request->description_etat,
                'localisation' => $request->localisation,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'premiers_soins' => $request->premiers_soins,
                'niveau_urgence' => $request->niveau_urgence ?? 'normale',
                'telephone_contact' => $request->telephone_contact ?? ($user->telephone ?? 'Non renseigné'),
                'point_rdv' => $request->point_rdv,
                'statut' => 'envoyee',
                'ambulance_id' => $request->input('ambulance_id') ?? null,
                'date_heure' => now()
            ]);

            $alerte->load(['etudiant.user']);

            // Affectation d'une ambulance disponible
            $ambulance = null;
            if ($request->filled('ambulance_id')) {
                $ambulance = Ambulance::find($request->input('ambulance_id'));
            } else {
                // Auto-affecter la première ambulance disponible avec un chauffeur
                $ambulance = Ambulance::disponible()->avecChauffeur()->first();
            }

            if ($ambulance && $ambulance->estDisponible() && $ambulance->chauffeur) {
                $chauffeur = $ambulance->chauffeur;
                $alerte->accepterAlerte($ambulance, $chauffeur);
                $alerte->logChangementStatut('envoyee', $chauffeur);
                try {
                    broadcast(new StatutAlerteChangeEvent($alerte));
                } catch (\Throwable $e) {
                    Log::error('Broadcast statut change failed', ['error' => $e->getMessage(), 'alerte_id' => $alerte->id]);
                }
            }

            DB::commit();

            try {
                broadcast(new NouvelleAlerteEvent($alerte));
            } catch (\Throwable $e) {
                Log::error('Broadcast Pusher failed for new alert', [
                    'error' => $e->getMessage(),
                    'alerte_id' => $alerte->id,
                    'user_id' => $user->id,
                ]);
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => '✅ Alerte #' . $alerte->id . ' envoyée avec succès !',
                    'data' => $alerte
                ]);
            }

            return redirect()
                ->route('alertes.index')
                ->with('success', '✅ Alerte #' . $alerte->id . ' envoyée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création alerte', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue: ' . $e->getMessage(),
                ], 500);
            }

            return back()
                ->withErrors(['error' => 'Une erreur est survenue: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Afficher une alerte (VUE WEB)
     */
    public function show($id)
    {
        $alerte = Alerte::with([
            'etudiant.user',
            'ambulance.chauffeur',
            'priseEnChargePar',
            'historique' => function($query) {
                $query->with('utilisateur')->latest();
            }
        ])->findOrFail($id);

        // Vérifier les permissions
        $user = auth()->user();
        if ($user->isEtudiant() && $alerte->etudiant_id !== $user->etudiant->id) {
            abort(403, 'Vous n\'avez pas accès à cette alerte');
        }

        return view('alertes.show', compact('alerte'));
    }

    /**
     * Interventions ambulancier (VUE WEB / API)
     */
    public function enCours(Request $request)
    {
        $user = auth()->user();

        $query = Alerte::with(['etudiant.user', 'ambulance.chauffeur'])
                        ->orderBy('date_heure', 'desc');

        if ($user->isAmbulancier()) {
            $query->where('prise_en_charge_par', $user->id);
        }

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        $alertes = $query->get();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $alertes,
            ]);
        }

        return view('alertes.en-cours', compact('alertes'));
    }

    /**
     * Historique des alertes (VUE WEB)
     */
    public function historique(Request $request)
    {
        $query = Alerte::with(['etudiant.user', 'ambulance']);

        // Filtrer par rôle (les étudiants ne voient que leurs propres alertes)
        $user = auth()->user();
        if ($user->isEtudiant()) {
            if ($user->etudiant) {
                $query->where('etudiant_id', $user->etudiant->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isAmbulancier()) {
            $query->where('prise_en_charge_par', $user->id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('niveau_urgence')) {
            $query->where('niveau_urgence', $request->niveau_urgence);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_heure', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_heure', '<=', $request->date_fin);
        }

        $alertes = $query->orderBy('date_heure', 'desc')->paginate(20);


        return view('alertes.historique', compact('alertes'));
    }

    /**
     * Statistiques des alertes (API)
     */
    public function statistiques(Request $request)
    {
        // Gardé en API pour les graphiques
        $query = Alerte::query();

        if ($request->has('debut') && $request->has('fin')) {
            $query->whereBetween('date_heure', [$request->debut, $request->fin]);
        }

        $stats = [
            'total' => $query->count(),
            'par_statut' => $query->clone()->select('statut', DB::raw('count(*) as total'))
                              ->groupBy('statut')
                              ->get(),
            'par_niveau_urgence' => $query->clone()->select('niveau_urgence', DB::raw('count(*) as total'))
                                   ->groupBy('niveau_urgence')
                                   ->get(),
            'en_cours' => $query->clone()->enCours()->count(),
            'terminees' => $query->clone()->terminees()->count(),
            'temps_moyen_reponse' => $this->calculerTempsMoyenReponse($query),
            'temps_moyen_intervention' => $this->calculerTempsMoyenIntervention($query),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    // ===== ACTIONS (POST) AVEC REDIRECTION =====

    public function accept(Request $request, $id)
    {
        $alerte = Alerte::findOrFail($id);

        if ($alerte->statut !== 'envoyee') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Cette alerte ne peut plus être prise en charge'], 422);
            }
            return back()->with('error', 'Cette alerte ne peut plus être prise en charge');
        }

        $user = auth()->user();

        if (!$user->isAmbulancier()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Seuls les ambulanciers peuvent prendre en charge une alerte'], 403);
            }
            return back()->with('error', 'Seuls les ambulanciers peuvent prendre en charge une alerte');
        }

        $ambulance = null;
        if ($request->filled('ambulance_id')) {
            $ambulance = Ambulance::find($request->ambulance_id);
        } else {
            $ambulance = $user->ambulances()->disponible()->first();
        }

        if (!$ambulance || !$ambulance->estDisponible()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Aucune ambulance disponible associée à votre compte'], 422);
            }
            return back()->with('error', 'Aucune ambulance disponible associée à votre compte');
        }

        $alerte->accepterAlerte($ambulance, $user);
        $alerte->logChangementStatut('envoyee', $user);

        try {
            broadcast(new StatutAlerteChangeEvent($alerte));
        } catch (\Throwable $e) {
            Log::error('Broadcast statut change failed', ['error' => $e->getMessage(), 'alerte_id' => $alerte->id]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Alerte prise en charge', 'data' => $alerte]);
        }

        return redirect()
            ->route('alertes.show', $alerte->id)
            ->with('success', '✅ Alerte #' . $alerte->id . ' prise en charge');
    }

    public function start($id)
    {
        $alerte = Alerte::findOrFail($id);

        if (!in_array($alerte->statut, ['recue', 'en_route'])) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Action non autorisée'], 422);
            }
            return back()->with('error', 'Action non autorisée');
        }

        $alerte->departAmbulance();
        $alerte->logChangementStatut('recue', auth()->user());

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Ambulance en route vers l\'intervention', 'data' => $alerte]);
        }

        return redirect()
            ->route('alertes.show', $alerte->id)
            ->with('success', '🚑 Ambulance en route vers l\'intervention');
    }

    public function arrive($id)
    {
        $alerte = Alerte::findOrFail($id);

        if (!in_array($alerte->statut, ['en_route', 'arrivee'])) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Action non autorisée'], 422);
            }
            return back()->with('error', 'Action non autorisée');
        }

        $alerte->arriverSurPlace();
        $alerte->logChangementStatut('en_route', auth()->user());

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Arrivée sur place', 'data' => $alerte]);
        }

        return redirect()
            ->route('alertes.show', $alerte->id)
            ->with('success', '📍 Arrivée sur place');
    }

    public function updateStatut(Request $request, $id)
    {
        $alerte = Alerte::findOrFail($id);
        $statut = $request->input('statut');
        $user = auth()->user();

        if (!$user->isAmbulancier() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        try {
            if ($statut === 'recue') {
                $ambulance = null;
                if ($request->filled('ambulance_id')) {
                    $ambulance = Ambulance::find($request->input('ambulance_id'));
                } elseif ($user->isAmbulancier()) {
                    $ambulance = $user->ambulances()->disponible()->first();
                }

                if (!$ambulance || !$ambulance->estDisponible()) {
                    return response()->json(['success' => false, 'message' => 'Aucune ambulance disponible'], 422);
                }
                if ($alerte->statut !== 'envoyee') {
                    return response()->json(['success' => false, 'message' => 'Cette alerte ne peut plus être prise en charge'], 422);
                }
                $alerte->accepterAlerte($ambulance, $user);
                $alerte->logChangementStatut('envoyee', $user);
            } elseif ($statut === 'en_route') {
                if (!in_array($alerte->statut, ['recue', 'en_route'])) {
                    return response()->json(['success' => false, 'message' => 'Action non autorisée'], 422);
                }
                $alerte->departAmbulance();
                $alerte->logChangementStatut('recue', $user);
            } elseif ($statut === 'arrivee') {
                if (!in_array($alerte->statut, ['en_route', 'arrivee'])) {
                    return response()->json(['success' => false, 'message' => 'Action non autorisée'], 422);
                }
                $alerte->arriverSurPlace();
                $alerte->logChangementStatut('en_route', $user);
            } elseif ($statut === 'terminee') {
                if ($alerte->statut !== 'arrivee') {
                    return response()->json(['success' => false, 'message' => 'L\'alerte doit être arrivée sur place pour être terminée'], 422);
                }
                $alerte->terminerAlerte();
                $alerte->logChangementStatut('arrivee', $user);
            } elseif ($statut === 'annulee') {
                if (in_array($alerte->statut, ['terminee', 'annulee'])) {
                    return response()->json(['success' => false, 'message' => 'Cette alerte est déjà terminée'], 422);
                }
                $motif = $request->input('commentaire', 'Annulée par l\'utilisateur');
                $alerte->annulerAlerte($motif);
                $alerte->logChangementStatut($alerte->statut, $user, $motif);
            } else {
                return response()->json(['success' => false, 'message' => 'Statut invalide'], 422);
            }

            return response()->json(['success' => true, 'data' => $alerte->refresh()]);
        } catch (\Exception $e) {
            Log::error('Erreur updateStatut alerte', ['error' => $e->getMessage(), 'alerte_id' => $alerte->id, 'user_id' => $user->id]);
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue'], 500);
        }
    }

    public function complete($id)
    {
        $alerte = Alerte::findOrFail($id);

        if (in_array($alerte->statut, ['terminee', 'annulee'])) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'L\'alerte est déjà terminée ou annulée'], 422);
            }
            return back()->with('error', 'L\'alerte est déjà terminée ou annulée');
        }

        $ancienStatut = $alerte->statut;
        $alerte->terminerAlerte();
        $alerte->logChangementStatut($ancienStatut, auth()->user());

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Intervention terminée avec succès', 'data' => $alerte]);
        }

        return redirect()
            ->route('alertes.index')
            ->with('success', '✅ Intervention terminée avec succès');
    }

    public function cancel($id, Request $request)
    {
        $alerte = Alerte::findOrFail($id);

        if (in_array($alerte->statut, ['terminee', 'annulee'])) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Cette alerte est déjà terminée'], 422);
            }
            return back()->with('error', 'Cette alerte est déjà terminée');
        }

        $motif = $request->input('commentaire', 'Annulée par l\'utilisateur');
        $alerte->annulerAlerte($motif);
        $alerte->logChangementStatut($alerte->statut, auth()->user(), $motif);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Alerte annulée', 'data' => $alerte]);
        }

        return redirect()
            ->route('alertes.index')
            ->with('success', '🗑️ Alerte #' . $alerte->id . ' annulée');
    }

    // ===== MÉTHODES PRIVÉES =====

    private function calculerTempsMoyenReponse($query)
    {
        $alertes = $query->clone()
                        ->whereNotNull('prise_en_charge_at')
                        ->get();

        if ($alertes->isEmpty()) {
            return null;
        }

        $totalMinutes = $alertes->sum(function ($alerte) {
            return $alerte->date_heure->diffInMinutes($alerte->prise_en_charge_at);
        });

        return round($totalMinutes / $alertes->count(), 2);
    }

    private function calculerTempsMoyenIntervention($query)
    {
        $alertes = $query->clone()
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
