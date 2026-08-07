<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use App\Models\LogSysteme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AmbulanceController extends Controller
{
    /**
     * Afficher la liste des ambulances (VUE WEB)
     */
    public function index(Request $request)
    {
        $query = Ambulance::with(['chauffeur']);

        // Filtres
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('immatriculation', 'LIKE', "%{$request->search}%")
                  ->orWhere('marque', 'LIKE', "%{$request->search}%")
                  ->orWhere('modele', 'LIKE', "%{$request->search}%");
            });
        }

        $ambulances = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistiques pour la vue
        $stats = [
            'total' => Ambulance::count(),
            'disponibles' => Ambulance::disponible()->count(),
            'en_service' => Ambulance::enService()->count(),
            'hors_service' => Ambulance::where('statut', 'hors_service')->count(),
            'maintenance' => Ambulance::where('statut', 'en_maintenance')->count(),
        ];

        return view('ambulances.index', compact('ambulances', 'stats'));
    }

    /**
     * Ambulances disponibles (API)
     */
    public function disponibles()
    {
        $ambulances = Ambulance::disponible()
                              ->with(['chauffeur'])
                              ->get();

        return response()->json([
            'success' => true,
            'data' => $ambulances
        ]);
    }

    /**
     * Formulaire de création (VUE WEB)
     */
    public function create()
    {
        $chauffeurs = User::ambulanciers()->actifs()->get();
        return view('ambulances.create', compact('chauffeurs'));
    }

    /**
     * Créer une ambulance (VUE WEB - Redirection)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'immatriculation' => 'required|string|max:20|unique:ambulances',
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'annee_fabrication' => 'nullable|integer|min:1900|max:' . date('Y'),
            'capacite' => 'nullable|integer|min:1',
            'equipements' => 'nullable|array',
            'chauffeur_id' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            if ($request->has('chauffeur_id') && $request->chauffeur_id) {
                $chauffeur = User::find($request->chauffeur_id);
                if (!$chauffeur || !$chauffeur->isAmbulancier()) {
                    return back()
                        ->withErrors(['chauffeur_id' => 'L\'utilisateur sélectionné n\'est pas un ambulancier'])
                        ->withInput();
                }
            }

            $ambulance = Ambulance::create($request->all());

            LogSysteme::enregistrer(
                'create_ambulance',
                'ambulances',
                ['ambulance_id' => $ambulance->id]
            );

            return redirect()
                ->route('ambulances.index')
                ->with('success', '✅ Ambulance ' . $ambulance->immatriculation . ' créée avec succès !');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Afficher une ambulance (VUE WEB)
     */
    public function show($id)
    {
        $ambulance = Ambulance::with(['chauffeur', 'alertes' => function($query) {
            $query->latest()->limit(10);
        }])->findOrFail($id);

        return view('ambulances.show', compact('ambulance'));
    }

    /**
     * Formulaire d'édition (VUE WEB)
     */
    public function edit($id)
    {
        $ambulance = Ambulance::with('chauffeur')->findOrFail($id);
        $chauffeurs = User::ambulanciers()->actifs()->get();
        return view('ambulances.edit', compact('ambulance', 'chauffeurs'));
    }

    /**
     * Mettre à jour une ambulance (VUE WEB - Redirection)
     */
    public function update(Request $request, $id)
    {
        $ambulance = Ambulance::find($id);

        if (!$ambulance) {
            return redirect()
                ->route('ambulances.index')
                ->with('error', 'Ambulance non trouvée');
        }

        $validator = Validator::make($request->all(), [
            'immatriculation' => 'sometimes|string|max:20|unique:ambulances,immatriculation,' . $id,
            'marque' => 'sometimes|string|max:100',
            'modele' => 'sometimes|string|max:100',
            'annee_fabrication' => 'nullable|integer|min:1900|max:' . date('Y'),
            'capacite' => 'nullable|integer|min:1',
            'equipements' => 'nullable|array',
            'chauffeur_id' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            if ($request->has('chauffeur_id') && $request->chauffeur_id) {
                $chauffeur = User::find($request->chauffeur_id);
                if (!$chauffeur || !$chauffeur->isAmbulancier()) {
                    return back()
                        ->withErrors(['chauffeur_id' => 'L\'utilisateur sélectionné n\'est pas un ambulancier'])
                        ->withInput();
                }
            }

            $ambulance->update($request->all());

            LogSysteme::enregistrer(
                'update_ambulance',
                'ambulances',
                ['ambulance_id' => $ambulance->id]
            );

            return redirect()
                ->route('ambulances.index')
                ->with('success', '✅ Ambulance ' . $ambulance->immatriculation . ' mise à jour avec succès !');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Mettre à jour le statut d'une ambulance (API)
     */
    public function updateStatut(Request $request, $id)
    {
        // Gardé en API pour les appels AJAX
        $ambulance = Ambulance::find($id);

        if (!$ambulance) {
            return response()->json([
                'success' => false,
                'message' => 'Ambulance non trouvée'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'statut' => 'required|in:disponible,en_service,hors_service,en_maintenance'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $ancienStatut = $ambulance->statut;
            $ambulance->statut = $request->statut;
            $ambulance->save();

            LogSysteme::enregistrer(
                'update_ambulance_statut',
                'ambulances',
                [
                    'ambulance_id' => $ambulance->id,
                    'ancien_statut' => $ancienStatut,
                    'nouveau_statut' => $request->statut
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'data' => $ambulance
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer une ambulance (VUE WEB - Redirection)
     */
    public function destroy($id)
    {
        $ambulance = Ambulance::find($id);

        if (!$ambulance) {
            return redirect()
                ->route('ambulances.index')
                ->with('error', 'Ambulance non trouvée');
        }

        try {
            $immatriculation = $ambulance->immatriculation;
            $ambulance->delete();

            LogSysteme::enregistrer(
                'delete_ambulance',
                'ambulances',
                ['ambulance_id' => $id]
            );

            return redirect()
                ->route('ambulances.index')
                ->with('success', '🗑️ Ambulance ' . $immatriculation . ' supprimée avec succès');

        } catch (\Exception $e) {
            return redirect()
                ->route('ambulances.index')
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Statistiques des ambulances (API)
     */
    public function statistiques()
    {
        $stats = [
            'total' => Ambulance::count(),
            'disponibles' => Ambulance::disponible()->count(),
            'en_service' => Ambulance::enService()->count(),
            'par_statut' => Ambulance::select('statut', DB::raw('count(*) as total'))
                                ->groupBy('statut')
                                ->get(),
            'avec_chauffeur' => Ambulance::avecChauffeur()->count(),
            'sans_chauffeur' => Ambulance::whereNull('chauffeur_id')->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
