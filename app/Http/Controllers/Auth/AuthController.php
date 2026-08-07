<?php
// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Traiter l'inscription (Version Web)
     * - Crée le compte User et la fiche Etudiant associée
     * - Affiche un message de succès
     * - Redirige vers la page de connexion
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'code_permanent' => 'required|string|max:20|unique:etudiants,code_permanent',
            'classe' => 'required|string|in:L1,L2,L3,M1,M2',
            'filiere' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $fullName = trim($request->prenom . ' ' . $request->nom);

            // 1. Créer le compte utilisateur (User)
            $user = User::create([
                'name' => $fullName,
                'email' => $request->email,
                'password' => $request->password,
                'telephone' => $request->telephone,
                'role' => 'etudiant',
                'is_active' => true
            ]);

            // 2. Créer la fiche Étudiant complète correspondante
            $etudiant = Etudiant::create([
                'user_id' => $user->id,
                'nom' => strtoupper(trim($request->nom)),
                'prenom' => ucfirst(strtolower(trim($request->prenom))),
                'code_permanent' => strtoupper(trim($request->code_permanent)),
                'telephone' => $request->telephone,
                'email' => $request->email,
                'classe' => $request->classe,
                'filiere' => trim($request->filiere),
            ]);

            DB::commit();

            return redirect()
                ->route('login')
                ->with('success', '✅ Votre compte étudiant (' . $etudiant->prenom . ' ' . $etudiant->nom . ') a été créé avec succès ! Veuillez vous connecter.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['email' => 'Erreur lors de la création du compte: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Traiter la connexion (Version Web)
     */
     public function login(Request $request)
    {
        $email = strtolower(trim($request->email));
        $password = $request->password;

        // ✅ Trouver l'utilisateur
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'Aucun compte trouvé avec cet email.'])
                ->withInput();
        }

        // ✅ Utiliser password_verify au lieu de Hash::check()
        if (!password_verify($password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Le mot de passe est incorrect.'])
                ->withInput();
        }

        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

        // Si ambulancier: rediriger vers ses interventions en cours
        if ($user->isAmbulancier()) {
            return redirect()->route('alertes.en-cours')
                ->with('success', 'Bonjour ' . $user->name . ' — voici vos interventions assignées.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Bonjour ' . $user->name . ' !');
    }

    /**
     * Déconnexion (Version Web)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }

    // ===== MÉTHODES POUR L'API (CONSERVEZ-LES) =====

    /**
     * Obtenir l'utilisateur connecté (API)
     */
    public function me(Request $request)
    {
        $user = $request->user();

        if ($user->isEtudiant()) {
            $user->load(['etudiant']);
        } elseif ($user->isAmbulancier()) {
            $user->load(['ambulances']);
        }

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    /**
     * Vérification du token (API)
     */
    public function verifyToken(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Token valide',
            'user' => $request->user()
        ]);
    }
}
