<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Connexion web (session) ou API (token Sanctum).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $email = strtolower(trim($credentials['email']));
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email ou mot de passe incorrect.',
                ], 422);
            }

            throw ValidationException::withMessages([
                'email' => 'Email ou mot de passe incorrect.',
            ]);
        }

        if (! $user->is_active) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compte désactivé.',
                ], 403);
            }

            throw ValidationException::withMessages([
                'email' => 'Votre compte est désactivé. Contactez l\'administration.',
            ]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        // ===== API : token Sanctum =====
        if ($this->isApiRequest($request)) {
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => $user,
            ]);
        }

        // ===== WEB : session =====
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard'))
            ->with('success', 'Bonjour '.$user->name.' !');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'code_permanent' => ['required', 'string', 'max:20', 'unique:etudiants,code_permanent'],
            'classe' => ['required', 'string', 'in:L1,L2,L3,M1,M2'],
            'filiere' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $user = null;

            DB::transaction(function () use ($data, &$user) {
                $user = User::create([
                    'name' => trim($data['prenom'].' '.$data['nom']),
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'telephone' => $data['telephone'],
                    'role' => 'etudiant',
                    'is_active' => true,
                ]);

                Etudiant::create([
                    'user_id' => $user->id,
                    'nom' => strtoupper(trim($data['nom'])),
                    'prenom' => ucfirst(strtolower(trim($data['prenom']))),
                    'code_permanent' => strtoupper(trim($data['code_permanent'])),
                    'telephone' => $data['telephone'],
                    'email' => $data['email'],
                    'classe' => $data['classe'],
                    'filiere' => trim($data['filiere']),
                ]);
            });
        } catch (\Throwable $e) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création du compte.',
                ], 500);
            }

            return back()
                ->withErrors(['email' => 'Erreur lors de la création du compte. Réessayez.'])
                ->withInput();
        }

        if ($this->isApiRequest($request)) {
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => $user,
            ], 201);
        }

        return redirect()
            ->route('login')
            ->with('success', 'Compte créé avec succès. Vous pouvez vous connecter.');
    }

    public function logout(Request $request)
    {
        if ($this->isApiRequest($request)) {
            $request->user()?->currentAccessToken()?->delete();

            return response()->json([
                'success' => true,
                'message' => 'Déconnecté.',
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }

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
            'user' => $user,
        ]);
    }

    public function verifyToken(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Token valide',
            'user' => $request->user(),
        ]);
    }

    private function isApiRequest(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }
}
