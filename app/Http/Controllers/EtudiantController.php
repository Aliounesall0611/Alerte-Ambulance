<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EtudiantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('role:administrateur')->except(['show', 'update']);
    }

    /**
     * Afficher la liste des étudiants (VUE WEB)
     */
    public function index(Request $request)
    {
        $query = Etudiant::with(['user']);

        if ($request->has('search')) {
            $query->search($request->search);
        }

        if ($request->has('classe')) {
            $query->where('classe', $request->classe);
        }

        if ($request->has('filiere')) {
            $query->where('filiere', $request->filiere);
        }

        $etudiants = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Etudiant::count(),
            'par_classe' => Etudiant::select('classe', DB::raw('count(*) as total'))
                ->groupBy('classe')
                ->get(),
            'par_filiere' => Etudiant::select('filiere', DB::raw('count(*) as total'))
                ->groupBy('filiere')
                ->get()
        ];

        return view('etudiant.index', compact('etudiants', 'stats'));
    }

    /**
     * Afficher un étudiant (VUE WEB)
     */
    public function show($id)
    {
        $etudiant = Etudiant::with(['user', 'alertes' => function($query) {
            $query->latest()->limit(10);
        }])->findOrFail($id);

        return view('etudiant.show', compact('etudiant'));
    }

    /**
     * Formulaire de création (VUE WEB)
     */
    public function create()
    {
        return view('etudiant.create');
    }

    /**
     * Formulaire d'édition (VUE WEB)
     */
    public function edit($id)
    {
        $etudiant = Etudiant::with('user')->findOrFail($id);
        return view('etudiant.edit', compact('etudiant'));
    }

    /**
     * Créer un étudiant (VUE WEB - Redirection)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'code_permanent' => 'required|string|max:20|unique:etudiants',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'classe' => 'nullable|string|max:100',
            'filiere' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'adresse' => 'nullable|string',
            'contact_urgence' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->prenom . ' ' . $request->nom,
                'email' => $request->email,
                'password' => Hash::make($request->code_permanent),
                'role' => 'etudiant',
                'telephone' => $request->telephone,
                'is_active' => true
            ]);

            $etudiant = Etudiant::create([
                'user_id' => $user->id,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'code_permanent' => $request->code_permanent,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'classe' => $request->classe,
                'filiere' => $request->filiere,
                'date_naissance' => $request->date_naissance,
                'lieu_naissance' => $request->lieu_naissance,
                'adresse' => $request->adresse,
                'contact_urgence' => $request->contact_urgence
            ]);

            DB::commit();

            return redirect()
                ->route('etudiants.index')
                ->with('success', '✅ Étudiant ' . $etudiant->prenom . ' ' . $etudiant->nom . ' créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Mettre à jour un étudiant (VUE WEB - Redirection)
     */
    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::find($id);

        if (!$etudiant) {
            return redirect()
                ->route('etudiants.index')
                ->with('error', 'Étudiant non trouvé');
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'classe' => 'nullable|string|max:100',
            'filiere' => 'nullable|string|max:100',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'adresse' => 'nullable|string',
            'contact_urgence' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $etudiant->update($request->all());

            if ($request->has('email')) {
                $etudiant->user->update(['email' => $request->email]);
            }

            if ($request->has('telephone')) {
                $etudiant->user->update(['telephone' => $request->telephone]);
            }

            if ($request->has('nom') || $request->has('prenom')) {
                $name = ($request->prenom ?? $etudiant->prenom) . ' ' . ($request->nom ?? $etudiant->nom);
                $etudiant->user->update(['name' => $name]);
            }

            return redirect()
                ->route('etudiants.index')
                ->with('success', '✅ Étudiant ' . $etudiant->prenom . ' ' . $etudiant->nom . ' mis à jour avec succès !');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Supprimer un étudiant (Redirection)
     */
    public function destroy($id)
    {
        $etudiant = Etudiant::find($id);

        if (!$etudiant) {
            return redirect()
                ->route('etudiants.index')
                ->with('error', 'Étudiant non trouvé');
        }

        try {
            $nom = $etudiant->prenom . ' ' . $etudiant->nom;
            $etudiant->user->delete();

            return redirect()
                ->route('etudiants.index')
                ->with('success', '🗑️ Étudiant ' . $nom . ' supprimé avec succès');

        } catch (\Exception $e) {
            return redirect()
                ->route('etudiants.index')
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Statistiques des étudiants (API)
     */
    public function statistiques()
    {
        $stats = [
            'total' => Etudiant::count(),
            'par_classe' => Etudiant::select('classe', DB::raw('count(*) as total'))
                ->groupBy('classe')
                ->get(),
            'par_filiere' => Etudiant::select('filiere', DB::raw('count(*) as total'))
                ->groupBy('filiere')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
