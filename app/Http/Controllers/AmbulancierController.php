<?php
// app/Http/Controllers/AmbulancierController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AmbulancierController extends Controller
{
    /**
     * Afficher la liste des ambulanciers
     */
    public function index()
    {
        $ambulanciers = User::ambulanciers()->actifs()->paginate(15);
        return view('ambulanciers.index', compact('ambulanciers'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('ambulanciers.create');
    }

    /**
     * Enregistrer un ambulancier
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'ambulancier',
                'telephone' => $request->telephone,
                'is_active' => true
            ]);

            DB::commit();

            return redirect()
                ->route('ambulanciers.index')
                ->with('success', '✅ Ambulancier ' . $user->name . ' créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Erreur: ' . $e->getMessage()])
                ->withInput();
        }
    }

     /**
     * Afficher un ambulancier (VUE WEB)
     */
    public function show($id)
    {
        $ambulancier = User::with(['ambulances'])->findOrFail($id);

        if (!$ambulancier->isAmbulancier()) {
            return redirect()
                ->route('ambulanciers.index')
                ->with('error', 'Cet utilisateur n\'est pas un ambulancier');
        }

        return view('ambulanciers.show', compact('ambulancier'));
    }

    /**
     * Formulaire d'édition (VUE WEB)
     */
    public function edit($id)
    {
        $ambulancier = User::findOrFail($id);

        if (!$ambulancier->isAmbulancier()) {
            return redirect()
                ->route('ambulanciers.index')
                ->with('error', 'Cet utilisateur n\'est pas un ambulancier');
        }

        return view('ambulanciers.edit', compact('ambulancier'));
    }

    /**
     * Mettre à jour un ambulancier (VUE WEB - Redirection)
     */
    public function update(Request $request, $id)
    {
        $ambulancier = User::findOrFail($id);

        if (!$ambulancier->isAmbulancier()) {
            return redirect()
                ->route('ambulanciers.index')
                ->with('error', 'Cet utilisateur n\'est pas un ambulancier');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'telephone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $ambulancier->name = $request->name;
            $ambulancier->email = $request->email;
            $ambulancier->telephone = $request->telephone;

            if ($request->filled('password')) {
                $ambulancier->password = $request->password;
            }

            $ambulancier->save();

            return redirect()
                ->route('ambulanciers.index')
                ->with('success', '✅ Ambulancier ' . $ambulancier->name . ' mis à jour avec succès !');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => 'Erreur: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Désactiver un ambulancier
     */
    public function toggleActive($id)
    {
        $ambulancier = User::findOrFail($id);

        if (!$ambulancier->isAmbulancier()) {
            return redirect()
                ->route('ambulanciers.index')
                ->with('error', 'Cet utilisateur n\'est pas un ambulancier');
        }

        $ambulancier->is_active = !$ambulancier->is_active;
        $ambulancier->save();

        $status = $ambulancier->is_active ? 'activé' : 'désactivé';
        return redirect()
            ->route('ambulanciers.index')
            ->with('success', '✅ Ambulancier ' . $status . ' avec succès');
    }

    /**
     * Supprimer un ambulancier
     */
    public function destroy($id)
    {
        $ambulancier = User::findOrFail($id);

        if (!$ambulancier->isAmbulancier()) {
            return redirect()
                ->route('ambulanciers.index')
                ->with('error', 'Cet utilisateur n\'est pas un ambulancier');
        }

        $name = $ambulancier->name;
        $ambulancier->delete();

        return redirect()
            ->route('ambulanciers.index')
            ->with('success', '🗑️ Ambulancier ' . $name . ' supprimé avec succès');
    }
}