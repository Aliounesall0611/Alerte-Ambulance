<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class AmbulancierController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->autoriserAdministration(
            $request->user()
        );

        $query =
            User::query()
                ->ambulanciers();

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search =
                trim(
                    (string) $request->input('search')
                );

            if ($search !== '') {
                $query->where(
                    function ($query) use ($search) {
                        $query
                            ->where(
                                'name',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'email',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'telephone',
                                'ILIKE',
                                '%' . $search . '%'
                            );
                    }
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | STATUT DU COMPTE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut_compte')) {
            match ($request->input('statut_compte')) {
                'actif' =>
                    $query->where('is_active', true),

                'inactif' =>
                    $query->where('is_active', false),

                default =>
                    null,
            };
        }

        /*
        |--------------------------------------------------------------------------
        | ÉTAT DE SERVICE V2
        |--------------------------------------------------------------------------
        */

        if ($request->filled('etat_service')) {
            switch ($request->input('etat_service')) {
                case 'en_intervention':

                    $query->whereIn(
                        'id',
                        Intervention::query()
                            ->actives()
                            ->whereNotNull(
                                'ambulancier_user_id'
                            )
                            ->select(
                                'ambulancier_user_id'
                            )
                    );

                    break;

                case 'en_service':

                    $query
                        ->whereIn(
                            'id',
                            AffectationService::query()
                                ->actives()
                                ->whereNotNull(
                                    'ambulancier_user_id'
                                )
                                ->select(
                                    'ambulancier_user_id'
                                )
                        )
                        ->whereNotIn(
                            'id',
                            Intervention::query()
                                ->actives()
                                ->whereNotNull(
                                    'ambulancier_user_id'
                                )
                                ->select(
                                    'ambulancier_user_id'
                                )
                        );

                    break;

                case 'hors_service':

                    $query->whereNotIn(
                        'id',
                        AffectationService::query()
                            ->actives()
                            ->whereNotNull(
                                'ambulancier_user_id'
                            )
                            ->select(
                                'ambulancier_user_id'
                            )
                    );

                    break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $ambulanciers =
            $query
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | ÉTAT OPÉRATIONNEL DES UTILISATEURS AFFICHÉS
        |--------------------------------------------------------------------------
        */

        $ids =
            $ambulanciers
                ->getCollection()
                ->pluck('id');

        $affectationsActives =
            $ids->isEmpty()
                ? collect()
                : AffectationService::query()
                    ->actives()
                    ->whereIn(
                        'ambulancier_user_id',
                        $ids
                    )
                    ->with('ambulance')
                    ->latest('debut_service')
                    ->get()
                    ->keyBy(
                        'ambulancier_user_id'
                    );

        $interventionsActives =
            $ids->isEmpty()
                ? collect()
                : Intervention::query()
                    ->actives()
                    ->whereIn(
                        'ambulancier_user_id',
                        $ids
                    )
                    ->with([
                        'ambulance',
                        'alerte',
                    ])
                    ->latest('affectee_at')
                    ->get()
                    ->keyBy(
                        'ambulancier_user_id'
                    );

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $base =
            User::query()
                ->ambulanciers();

        $stats = [
            'total' =>
                (clone $base)
                    ->count(),

            'actifs' =>
                (clone $base)
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'inactifs' =>
                (clone $base)
                    ->where(
                        'is_active',
                        false
                    )
                    ->count(),

            'en_service' =>
                User::query()
                    ->ambulanciers()
                    ->where(
                        'is_active',
                        true
                    )
                    ->whereIn(
                        'id',
                        AffectationService::query()
                            ->actives()
                            ->whereNotNull(
                                'ambulancier_user_id'
                            )
                            ->select(
                                'ambulancier_user_id'
                            )
                    )
                    ->count(),

            'en_intervention' =>
                User::query()
                    ->ambulanciers()
                    ->where(
                        'is_active',
                        true
                    )
                    ->whereIn(
                        'id',
                        Intervention::query()
                            ->actives()
                            ->whereNotNull(
                                'ambulancier_user_id'
                            )
                            ->select(
                                'ambulancier_user_id'
                            )
                    )
                    ->count(),
        ];

        return view(
            'ambulanciers.index',
            compact(
                'ambulanciers',
                'affectationsActives',
                'interventionsActives',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->autoriserAdministration(
            $request->user()
        );

        return view(
            'ambulanciers.create'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->autoriserAdministration(
            $request->user()
        );

        /*
         * Normalisation email.
         */
        if ($request->filled('email')) {
            $request->merge([
                'email' =>
                    mb_strtolower(
                        trim(
                            (string) $request->email
                        )
                    ),
            ]);
        }

        $validator =
            Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique(
                            'users',
                            'email'
                        ),
                    ],

                    'telephone' => [
                        'required',
                        'string',
                        'max:20',
                    ],

                    'adresse' => [
                        'nullable',
                        'string',
                        'max:255',
                    ],

                    'password' => [
                        'required',
                        'string',
                        'min:8',
                        'confirmed',
                    ],
                ]
            );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $validated =
                $validator->validated();

            $ambulancier =
                DB::transaction(
                    function () use ($validated) {
                        /*
                         * On utilise l'affectation directe
                         * des propriétés pour ne pas dépendre
                         * inutilement de $fillable.
                         */
                        $ambulancier =
                            new User();

                        $ambulancier->name =
                            trim(
                                $validated['name']
                            );

                        $ambulancier->email =
                            $validated['email'];

                        $ambulancier->telephone =
                            trim(
                                $validated['telephone']
                            );

                        $ambulancier->adresse =
                            $validated['adresse']
                            ?? null;

                        $ambulancier->password =
                            Hash::make(
                                $validated['password']
                            );

                        $ambulancier->role =
                            'ambulancier';

                        $ambulancier->is_active =
                            true;

                        $ambulancier->save();

                        return $ambulancier;
                    },
                    attempts: 3
                );

            return redirect()
                ->route(
                    'ambulanciers.show',
                    $ambulancier->id
                )
                ->with(
                    'success',
                    'Ambulancier '
                    . $ambulancier->name
                    . ' créé avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Création ambulancier impossible',
                [
                    'admin_user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()
                ->withErrors([
                    'error' =>
                        'Impossible de créer l’ambulancier.',
                ])
                ->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        $id
    ) {
        $ambulancier =
            User::query()
                ->ambulanciers()
                ->findOrFail($id);

        $this->autoriserConsultation(
            $request->user(),
            $ambulancier
        );

        /*
        |--------------------------------------------------------------------------
        | AFFECTATION ACTIVE
        |--------------------------------------------------------------------------
        */

        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with('ambulance')
                ->latest('debut_service')
                ->first();

        /*
        |--------------------------------------------------------------------------
        | INTERVENTION ACTIVE
        |--------------------------------------------------------------------------
        */

        $interventionActive =
            Intervention::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with([
                    'ambulance',
                    'alerte',
                ])
                ->latest('affectee_at')
                ->first();

        /*
        |--------------------------------------------------------------------------
        | HISTORIQUE DE SERVICE
        |--------------------------------------------------------------------------
        */

        $affectationsRecentes =
            AffectationService::query()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with('ambulance')
                ->latest('debut_service')
                ->limit(10)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | HISTORIQUE DES INTERVENTIONS
        |--------------------------------------------------------------------------
        */

        $interventionsRecentes =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with([
                    'ambulance',
                    'alerte',
                ])
                ->latest('affectee_at')
                ->latest('id')
                ->limit(10)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES PERSONNELLES
        |--------------------------------------------------------------------------
        */

        $stats = [
            'affectations' =>
                AffectationService::query()
                    ->where(
                        'ambulancier_user_id',
                        $ambulancier->id
                    )
                    ->count(),

            'interventions' =>
                Intervention::query()
                    ->where(
                        'ambulancier_user_id',
                        $ambulancier->id
                    )
                    ->count(),

            'terminees' =>
                Intervention::query()
                    ->where(
                        'ambulancier_user_id',
                        $ambulancier->id
                    )
                    ->where(
                        'statut',
                        'terminee'
                    )
                    ->count(),

            'refusees' =>
                Intervention::query()
                    ->where(
                        'ambulancier_user_id',
                        $ambulancier->id
                    )
                    ->where(
                        'statut',
                        'refusee'
                    )
                    ->count(),
        ];

        return view(
            'ambulanciers.show',
            compact(
                'ambulancier',
                'affectationActive',
                'interventionActive',
                'affectationsRecentes',
                'interventionsRecentes',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(
        Request $request,
        $id
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        $ambulancier =
            User::query()
                ->ambulanciers()
                ->findOrFail($id);

        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with('ambulance')
                ->latest('debut_service')
                ->first();

        $interventionActive =
            Intervention::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->with([
                    'ambulance',
                    'alerte',
                ])
                ->latest('affectee_at')
                ->first();

        return view(
            'ambulanciers.edit',
            compact(
                'ambulancier',
                'affectationActive',
                'interventionActive'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        $ambulancier =
            User::query()
                ->ambulanciers()
                ->findOrFail($id);

        if ($request->filled('email')) {
            $request->merge([
                'email' =>
                    mb_strtolower(
                        trim(
                            (string) $request->email
                        )
                    ),
            ]);
        }

        $validator =
            Validator::make(
                $request->all(),
                [
                    'name' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique(
                            'users',
                            'email'
                        )->ignore(
                            $ambulancier->id
                        ),
                    ],

                    'telephone' => [
                        'required',
                        'string',
                        'max:20',
                    ],

                    'adresse' => [
                        'nullable',
                        'string',
                        'max:255',
                    ],

                    'password' => [
                        'nullable',
                        'string',
                        'min:8',
                        'confirmed',
                    ],
                ]
            );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $validated =
                $validator->validated();

            DB::transaction(
                function () use (
                    $ambulancier,
                    $validated
                ) {
                    $ambulancier =
                        User::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $ambulancier->id
                            );

                    /*
                     * Protection :
                     * la méthode ne doit jamais permettre
                     * de changer le rôle.
                     */
                    if (!$ambulancier->isAmbulancier()) {
                        abort(404);
                    }

                    $ambulancier->name =
                        trim(
                            $validated['name']
                        );

                    $ambulancier->email =
                        $validated['email'];

                    $ambulancier->telephone =
                        trim(
                            $validated['telephone']
                        );

                    $ambulancier->adresse =
                        $validated['adresse']
                        ?? null;

                    if (
                        !empty(
                            $validated['password']
                        )
                    ) {
                        $ambulancier->password =
                            Hash::make(
                                $validated['password']
                            );
                    }

                    /*
                     * Le rôle et le statut actif ne sont
                     * pas modifiés depuis ce formulaire.
                     */
                    $ambulancier->role =
                        'ambulancier';

                    $ambulancier->save();
                },
                attempts: 3
            );

            return redirect()
                ->route(
                    'ambulanciers.show',
                    $ambulancier->id
                )
                ->with(
                    'success',
                    'Informations de l’ambulancier mises à jour.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Modification ambulancier impossible',
                [
                    'ambulancier_user_id' =>
                        $ambulancier->id,

                    'admin_user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()
                ->withErrors([
                    'error' =>
                        'Impossible de mettre à jour cet ambulancier.',
                ])
                ->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVER / DÉSACTIVER
    |--------------------------------------------------------------------------
    */

    public function toggleActive(
        Request $request,
        $id
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        $ambulancier =
            User::query()
                ->ambulanciers()
                ->findOrFail($id);

        /*
         * Activation :
         * aucune contrainte particulière.
         */
        if (!$ambulancier->is_active) {
            $ambulancier->is_active =
                true;

            $ambulancier->save();

            return back()
                ->with(
                    'success',
                    'Ambulancier activé avec succès.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DÉSACTIVATION
        |--------------------------------------------------------------------------
        |
        | On ne doit jamais désactiver quelqu'un
        | actuellement engagé dans le workflow.
        |
        */

        $interventionActive =
            Intervention::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->exists();

        if ($interventionActive) {
            return back()
                ->with(
                    'error',
                    'Impossible de désactiver cet ambulancier : une intervention est actuellement en cours.'
                );
        }

        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->exists();

        if ($affectationActive) {
            return back()
                ->with(
                    'error',
                    'Impossible de désactiver cet ambulancier tant que son affectation de service est active.'
                );
        }

        $ambulancier->is_active =
            false;

        $ambulancier->save();

        return back()
            ->with(
                'success',
                'Ambulancier désactivé avec succès.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        $id
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        $ambulancier =
            User::query()
                ->ambulanciers()
                ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | CONSERVATION DE L'HISTORIQUE
        |--------------------------------------------------------------------------
        |
        | Dès qu'un ambulancier possède des données métier,
        | on conserve son compte et on demande une désactivation.
        |
        */

        $aDesAffectations =
            AffectationService::query()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->exists();

        $aDesInterventions =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $ambulancier->id
                )
                ->exists();

        if (
            $aDesAffectations
            || $aDesInterventions
        ) {
            return back()
                ->with(
                    'error',
                    'Cet ambulancier possède un historique opérationnel. Il ne peut pas être supprimé ; désactivez plutôt son compte.'
                );
        }

        try {
            $name =
                $ambulancier->name;

            DB::transaction(
                function () use ($ambulancier) {
                    $ambulancier->delete();
                },
                attempts: 3
            );

            return redirect()
                ->route(
                    'ambulanciers.index'
                )
                ->with(
                    'success',
                    'Ambulancier '
                    . $name
                    . ' supprimé avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Suppression ambulancier impossible',
                [
                    'ambulancier_user_id' =>
                        $ambulancier->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()
                ->with(
                    'error',
                    'Impossible de supprimer cet ambulancier.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATIONS
    |--------------------------------------------------------------------------
    */

    private function autoriserAdministration(
        ?User $user
    ): void {
        if (
            !$user
            || !$user->isAdmin()
        ) {
            abort(
                403,
                'Accès réservé aux administrateurs.'
            );
        }
    }

    private function autoriserConsultation(
        ?User $user,
        User $ambulancier
    ): void {
        if (!$user) {
            abort(403);
        }

        if ($user->isAdmin()) {
            return;
        }

        if (
            $user->isAmbulancier()
            && (int) $user->id
                === (int) $ambulancier->id
        ) {
            return;
        }

        abort(
            403,
            'Vous n’avez pas accès à cette fiche.'
        );
    }
}
