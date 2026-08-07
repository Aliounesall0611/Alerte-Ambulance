<?php
// app/Http/Controllers/Web/ProfileController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Afficher le profil de l'utilisateur
     */
    public function index()
    {
        $user = auth()->user();

        // Charger les relations selon le rôle
        if ($user->role === 'etudiant') {
            $user->load(['etudiant']);
        } elseif ($user->role === 'ambulancier') {
            $user->load(['ambulances']);
        }

        return view('profile', compact('user'));
    }

    /**
     * Mettre à jour le profil
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
            'photo' => 'nullable|image|max:2048' // 2MB max
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Vérifier le mot de passe actuel si changement demandé
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect'])
                    ->withInput();
            }
        }

        // Mettre à jour les informations de base
        $user->name = $request->name;
        $user->email = $request->email;
        $user->telephone = $request->telephone;

        // Mettre à jour le mot de passe si fourni
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Gérer la photo
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('photos', $filename, 'public');
            $user->photo = $filename;
        }

        $user->save();

        // Mettre à jour les informations spécifiques selon le rôle
        if ($user->role === 'etudiant' && $user->etudiant) {
            $etudiant = $user->etudiant;
            $etudiant->email = $request->email;
            $etudiant->telephone = $request->telephone;
            $etudiant->save();
        }

        return redirect()->route('profile')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Le mot de passe actuel est incorrect'
            ], 400);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe changé avec succès'
        ]);
    }

    /**
     * Mettre à jour la photo de profil
     */
    public function updatePhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        // Supprimer l'ancienne photo
        if ($user->photo && file_exists(storage_path('app/public/photos/' . $user->photo))) {
            unlink(storage_path('app/public/photos/' . $user->photo));
        }

        $file = $request->file('photo');
        $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('photos', $filename, 'public');
        $user->photo = $filename;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Photo mise à jour',
            'photo_url' => asset('storage/photos/' . $filename)
        ]);
    }
}