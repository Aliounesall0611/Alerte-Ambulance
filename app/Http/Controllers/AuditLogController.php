<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Throwable;

class AuditLogController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | JOURNAL D'AUDIT
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->verifierAdministrateur($request);

        $query =
            AuditLog::query()
                ->with([
                    'user:id,name,email,role',
                ]);

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('q')) {
            $search =
                trim(
                    (string) $request->input('q')
                );

            if ($search !== '') {
                $query->where(
                    function (Builder $query) use ($search) {
                        $query
                            ->where(
                                'action',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'entity_type',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'ip_address',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhereHas(
                                'user',
                                function (Builder $query) use ($search) {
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
                                        );
                                }
                            );
                    }
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ACTION
        |--------------------------------------------------------------------------
        */

        if ($request->filled('action')) {
            $query->where(
                'action',
                (string) $request->input('action')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TYPE D'ENTITÉ
        |--------------------------------------------------------------------------
        */

        if ($request->filled('entity_type')) {
            $query->where(
                'entity_type',
                (string) $request->input('entity_type')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | UTILISATEUR
        |--------------------------------------------------------------------------
        */

        if ($request->filled('user_id')) {
            $query->where(
                'user_id',
                (int) $request->input('user_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PÉRIODE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date_debut')) {
            try {
                $dateDebut =
                    Carbon::createFromFormat(
                        'Y-m-d',
                        (string) $request->input('date_debut')
                    )->startOfDay();

                $query->where(
                    'created_at',
                    '>=',
                    $dateDebut
                );

            } catch (Throwable) {
                // Une valeur de filtre invalide est simplement ignorée.
            }
        }

        if ($request->filled('date_fin')) {
            try {
                $dateFin =
                    Carbon::createFromFormat(
                        'Y-m-d',
                        (string) $request->input('date_fin')
                    )->endOfDay();

                $query->where(
                    'created_at',
                    '<=',
                    $dateFin
                );

            } catch (Throwable) {
                // Une valeur de filtre invalide est simplement ignorée.
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ID DE RESSOURCE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('entity_id')) {
            $query->where(
                'entity_id',
                (int) $request->input('entity_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $logs =
            $query
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(30)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | FILTRES DISPONIBLES
        |--------------------------------------------------------------------------
        */

        $actions =
            AuditLog::query()
                ->whereNotNull('action')
                ->distinct()
                ->orderBy('action')
                ->pluck('action');

        $entityTypes =
            AuditLog::query()
                ->whereNotNull('entity_type')
                ->distinct()
                ->orderBy('entity_type')
                ->pluck('entity_type');

        $users =
            User::query()
                ->whereHas('auditLogs')
                ->orderBy('name')
                ->get([
                    'id',
                    'name',
                    'email',
                    'role',
                ]);

        /*
        |--------------------------------------------------------------------------
        | LIBELLÉS MÉTIER
        |--------------------------------------------------------------------------
        */

        $actionOptions = [];

        foreach ($actions as $action) {
            $actionOptions[$action] =
                $this->libelleAction(
                    $action
                );
        }

        $entityOptions = [];

        foreach ($entityTypes as $entityType) {
            $entityOptions[$entityType] =
                $this->libelleEntite(
                    $entityType
                );
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $stats = [
            'total' =>
                AuditLog::query()
                    ->count(),

            'aujourdhui' =>
                AuditLog::query()
                    ->whereBetween(
                        'created_at',
                        [
                            now()
                                ->copy()
                                ->startOfDay(),

                            now()
                                ->copy()
                                ->endOfDay(),
                        ]
                    )
                    ->count(),

            'sept_derniers_jours' =>
                AuditLog::query()
                    ->where(
                        'created_at',
                        '>=',
                        now()
                            ->copy()
                            ->subDays(7)
                    )
                    ->count(),

            'utilisateurs' =>
                AuditLog::query()
                    ->whereNotNull('user_id')
                    ->distinct()
                    ->count('user_id'),

            'entites' =>
                AuditLog::query()
                    ->whereNotNull('entity_type')
                    ->distinct()
                    ->count('entity_type'),

            'anonymes' =>
                AuditLog::query()
                    ->whereNull('user_id')
                    ->count(),
        ];

        return view(
            'audit.index',
            compact(
                'logs',
                'actions',
                'entityTypes',
                'users',
                'stats',
                'actionOptions',
                'entityOptions'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTAIL
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        AuditLog $auditLog
    ) {
        $this->verifierAdministrateur($request);

        $auditLog->load([
            'user:id,name,email,role',
        ]);

        /*
         * Les données originales du journal ne sont jamais modifiées.
         *
         * On construit simplement une représentation métier
         * destinée à l'interface.
         */

        $actionLabel =
            $this->libelleAction(
                $auditLog->action
            );

        $entityLabel =
            $this->libelleEntite(
                $auditLog->entity_type
            );

        $roleLabel =
            $this->libelleRole(
                $auditLog->user?->role
            );

        $oldValuesDisplay =
            $this->preparerValeursAudit(
                $auditLog->old_values
            );

        $newValuesDisplay =
            $this->preparerValeursAudit(
                $auditLog->new_values
            );

        return view(
            'audit.show',
            compact(
                'auditLog',
                'actionLabel',
                'entityLabel',
                'roleLabel',
                'oldValuesDisplay',
                'newValuesDisplay'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRÉPARATION DES VALEURS
    |--------------------------------------------------------------------------
    */

    private function preparerValeursAudit(
        ?array $values,
        ?string $prefix = null
    ): array {
        if (empty($values)) {
            return [];
        }

        $resultat = [];

        foreach ($values as $champ => $valeur) {
            /*
             * Certains audits possèdent des sous-ensembles :
             *
             * service
             * ambulance
             * intervention
             * alerte
             *
             * On les transforme en lignes lisibles.
             */
            if (is_array($valeur)) {
                $prefixe =
                    $this->libelleGroupe(
                        (string) $champ
                    );

                $enfants =
                    $this->preparerValeursAudit(
                        $valeur,
                        $prefixe
                    );

                foreach ($enfants as $enfant) {
                    $resultat[] =
                        $enfant;
                }

                continue;
            }

            $libelle =
                $this->libelleChamp(
                    (string) $champ
                );

            if ($prefix) {
                $libelle =
                    $prefix
                    . ' — '
                    . $libelle;
            }

            $resultat[] = [
                'champ' =>
                    (string) $champ,

                'libelle' =>
                    $libelle,

                'valeur' =>
                    $this->formaterValeur(
                        (string) $champ,
                        $valeur
                    ),
            ];
        }

        return $resultat;
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — ACTIONS
    |--------------------------------------------------------------------------
    */

    private function libelleAction(
        ?string $action
    ): string {
        if (!$action) {
            return 'Action non précisée';
        }

        return match ($action) {
            /*
             * Gardes.
             */
            'garde_planifiee' =>
                'Garde planifiée',

            'garde_demarrage' =>
                'Garde démarrée',

            'garde_terminee' =>
                'Garde terminée',

            'garde_annulee' =>
                'Garde annulée',

            /*
             * Ambulances.
             */
            'ambulance_creation' =>
                'Ambulance créée',

            'ambulance_modification' =>
                'Ambulance modifiée',

            'ambulance_statut_modification' =>
                'État de l’ambulance modifié',

            'ambulance_suppression' =>
                'Ambulance supprimée',

            /*
             * Maintenance.
             */
            'maintenance_planifiee' =>
                'Maintenance planifiée',

            'maintenance_demarrage' =>
                'Maintenance démarrée',

            'maintenance_terminee' =>
                'Maintenance terminée',

            'maintenance_annulee' =>
                'Maintenance annulée',

            /*
             * Équipements.
             */
            'equipement_creation' =>
                'Équipement créé',

            'equipement_modification' =>
                'Équipement modifié',

            'equipement_activation' =>
                'Équipement activé',

            'equipement_desactivation' =>
                'Équipement désactivé',

            'ambulance_equipements_modification' =>
                'Inventaire de l’ambulance modifié',

            /*
             * Interventions.
             */
            'intervention_statut_change' =>
                'État de l’intervention modifié',

            'intervention_terminee' =>
                'Intervention terminée',

            /*
             * Fallback.
             */
            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $action
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — ENTITÉS
    |--------------------------------------------------------------------------
    */

    private function libelleEntite(
        ?string $entityType
    ): string {
        if (!$entityType) {
            return 'Ressource non précisée';
        }

        return match ($entityType) {
            'affectation_service' =>
                'Garde & service',

            'ambulance',
            'ambulances' =>
                'Ambulance',

            'intervention',
            'interventions' =>
                'Intervention',

            'maintenance',
            'maintenances' =>
                'Maintenance',

            'equipement',
            'equipements' =>
                'Équipement',

            'alerte',
            'alertes' =>
                'Alerte',

            'user',
            'users' =>
                'Utilisateur',

            'etudiant',
            'etudiants' =>
                'Étudiant',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $entityType
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — GROUPES
    |--------------------------------------------------------------------------
    */

    private function libelleGroupe(
        string $groupe
    ): string {
        return match ($groupe) {
            'service' =>
                'Garde',

            'ambulance' =>
                'Ambulance',

            'ambulancier' =>
                'Ambulancier',

            'intervention' =>
                'Intervention',

            'alerte' =>
                'Alerte',

            'maintenance' =>
                'Maintenance',

            'equipement' =>
                'Équipement',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $groupe
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — CHAMPS
    |--------------------------------------------------------------------------
    */

    private function libelleChamp(
        string $champ
    ): string {
        return match ($champ) {
            'id' =>
                'Identifiant',

            'ambulance_id' =>
                'Ambulance',

            'ambulancier_user_id' =>
                'Ambulancier',

            'user_id' =>
                'Utilisateur',

            'alerte_id' =>
                'Alerte',

            'intervention_id' =>
                'Intervention',

            'maintenance_id' =>
                'Maintenance',

            'equipement_id' =>
                'Équipement',

            'affectation_service_id' =>
                'Garde',

            'immatriculation' =>
                'Immatriculation',

            'marque' =>
                'Marque',

            'modele' =>
                'Modèle',

            'annee_fabrication' =>
                'Année de fabrication',

            'kilometrage' =>
                'Kilométrage',

            'capacite' =>
                'Capacité',

            'statut' =>
                'Statut',

            'statut_v2' =>
                'Statut',

            'statut_technique' =>
                'État technique',

            'statut_disponibilite' =>
                'Disponibilité',

            'debut_service' =>
                'Début de la garde',

            'fin_service' =>
                'Fin de la garde',

            'affectee_at' =>
                'Date d’affectation',

            'acceptee_at' =>
                'Date d’acceptation',

            'depart_at' =>
                'Départ',

            'arrivee_at' =>
                'Arrivée sur place',

            'prise_en_charge_at' =>
                'Prise en charge',

            'terminee_at' =>
                'Fin de l’intervention',

            'latitude' =>
                'Latitude',

            'longitude' =>
                'Longitude',

            'position_updated_at' =>
                'Dernière mise à jour de position',

            'derniere_maintenance' =>
                'Dernière maintenance',

            'prochaine_maintenance' =>
                'Prochaine maintenance',

            'nom' =>
                'Nom',

            'code' =>
                'Code',

            'categorie' =>
                'Catégorie',

            'description' =>
                'Description',

            'quantite' =>
                'Quantité',

            'etat' =>
                'État',

            'is_active' =>
                'Actif',

            'cout' =>
                'Coût',

            'type_maintenance' =>
                'Type de maintenance',

            'date_debut' =>
                'Date de début',

            'date_fin' =>
                'Date de fin',

            'prochaine_echeance' =>
                'Prochaine échéance',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $champ
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | FORMATAGE DES VALEURS
    |--------------------------------------------------------------------------
    */

    private function formaterValeur(
        string $champ,
        mixed $valeur
    ): string {
        if ($valeur === null) {
            return 'Non renseigné';
        }

        /*
         * Booléens.
         */
        if (is_bool($valeur)) {
            return $valeur
                ? 'Oui'
                : 'Non';
        }

        /*
         * Identifiant ambulance.
         */
        if (
            $champ === 'ambulance_id'
            &&
            is_numeric($valeur)
        ) {
            $ambulance =
                Ambulance::query()
                    ->find(
                        (int) $valeur
                    );

            if ($ambulance) {
                return
                    $ambulance->immatriculation
                    . ' (#'
                    . $ambulance->id
                    . ')';
            }

            return '#' . $valeur;
        }

        /*
         * Identifiant ambulancier.
         */
        if (
            $champ === 'ambulancier_user_id'
            &&
            is_numeric($valeur)
        ) {
            $ambulancier =
                User::query()
                    ->find(
                        (int) $valeur
                    );

            if ($ambulancier) {
                return
                    $ambulancier->name
                    . ' (#'
                    . $ambulancier->id
                    . ')';
            }

            return '#' . $valeur;
        }

        /*
         * Utilisateur.
         */
        if (
            $champ === 'user_id'
            &&
            is_numeric($valeur)
        ) {
            $user =
                User::query()
                    ->find(
                        (int) $valeur
                    );

            if ($user) {
                return
                    $user->name
                    . ' (#'
                    . $user->id
                    . ')';
            }

            return '#' . $valeur;
        }

        /*
         * Autres identifiants.
         */
        if (
            str_ends_with(
                $champ,
                '_id'
            )
            &&
            is_numeric($valeur)
        ) {
            return '#' . $valeur;
        }

        /*
         * Statuts et états.
         */
        if (
            in_array(
                $champ,
                [
                    'statut',
                    'statut_v2',
                    'statut_technique',
                    'statut_disponibilite',
                    'etat',
                ],
                true
            )
        ) {
            return $this->libelleStatut(
                (string) $valeur
            );
        }

        /*
         * Rôle.
         */
        if ($champ === 'role') {
            return $this->libelleRole(
                (string) $valeur
            );
        }

        /*
         * Dates.
         */
        if (
            $this->estChampDate(
                $champ
            )
            &&
            is_string($valeur)
        ) {
            try {
                return Carbon::parse(
                    $valeur
                )->format(
                    'd/m/Y à H:i'
                );

            } catch (Throwable) {
                return $valeur;
            }
        }

        /*
         * Tableaux éventuels.
         */
        if (is_array($valeur)) {
            return implode(
                ', ',
                array_map(
                    fn ($item) =>
                        is_scalar($item)
                            ? (string) $item
                            : 'Valeur complexe',
                    $valeur
                )
            );
        }

        return (string) $valeur;
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — STATUTS
    |--------------------------------------------------------------------------
    */

    private function libelleStatut(
        string $statut
    ): string {
        return match ($statut) {
            /*
             * Gardes.
             */
            'planifie',
            'planifiee' =>
                'Planifiée',

            'actif',
            'active' =>
                'Active',

            'termine',
            'terminee' =>
                'Terminée',

            'annule',
            'annulee' =>
                'Annulée',

            /*
             * Ambulances.
             */
            'operationnelle' =>
                'Opérationnelle',

            'maintenance',
            'en_maintenance' =>
                'En maintenance',

            'hors_service' =>
                'Hors service',

            'disponible' =>
                'Disponible',

            'indisponible' =>
                'Indisponible',

            'en_intervention' =>
                'En intervention',

            'en_service' =>
                'En service',

            /*
             * Interventions.
             */
            'affectee' =>
                'Affectée',

            'acceptee' =>
                'Acceptée',

            'en_route' =>
                'En route',

            'sur_place' =>
                'Sur place',

            'prise_en_charge' =>
                'Prise en charge',

            'en_transport' =>
                'En transport',

            'refusee' =>
                'Refusée',

            /*
             * Alertes.
             */
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'En cours d’affectation',

            'en_attente_ressource' =>
                'En attente de ressources',

            'cloturee' =>
                'Clôturée',

            /*
             * Équipements.
             */
            'operationnelle' =>
                'Opérationnel',

            'defectueux' =>
                'Défectueux',

            'manquant' =>
                'Manquant',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $statut
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | LIBELLÉS — RÔLES
    |--------------------------------------------------------------------------
    */

    private function libelleRole(
        ?string $role
    ): string {
        if (!$role) {
            return '—';
        }

        return match ($role) {
            'administrateur' =>
                'Administrateur',

            'ambulancier' =>
                'Ambulancier',

            'etudiant' =>
                'Étudiant',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $role
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTECTION DES DATES
    |--------------------------------------------------------------------------
    */

    private function estChampDate(
        string $champ
    ): bool {
        return
            str_ends_with(
                $champ,
                '_at'
            )
            ||
            str_starts_with(
                $champ,
                'date_'
            )
            ||
            in_array(
                $champ,
                [
                    'debut_service',
                    'fin_service',
                    'derniere_maintenance',
                    'prochaine_maintenance',
                    'prochaine_echeance',
                ],
                true
            );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION
    |--------------------------------------------------------------------------
    */

    private function verifierAdministrateur(
        Request $request
    ): void {
        abort_unless(
            $request->user()
            &&
            $request->user()->isAdmin(),
            403
        );
    }
}