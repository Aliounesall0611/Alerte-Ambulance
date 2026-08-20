<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        /*
        |--------------------------------------------------------------------------
        | V1 - Compatibilité
        |--------------------------------------------------------------------------
        */
        'etudiant_id',
        'ambulance_id',
        'prise_en_charge_par',

        /*
        |--------------------------------------------------------------------------
        | V2
        |--------------------------------------------------------------------------
        */
        'reference',
        'demandeur_user_id',
        'victime_etudiant_id',
        'victime_type',
        'victime_nom',
        'victime_prenom',
        'type_urgence',

        /*
        |--------------------------------------------------------------------------
        | Localisation
        |--------------------------------------------------------------------------
        */
        'localisation',
        'latitude',
        'longitude',
        'precision_gps',

        /*
        |--------------------------------------------------------------------------
        | Données médicales
        |--------------------------------------------------------------------------
        */
        'description_etat',
        'premiers_soins',
        'niveau_urgence',
        'niveau_signale',
        'niveau_evalue',

        /*
        |--------------------------------------------------------------------------
        | Statuts
        |--------------------------------------------------------------------------
        */
        'statut',
        'statut_v2',

        /*
        |--------------------------------------------------------------------------
        | Dates V1
        |--------------------------------------------------------------------------
        */
        'date_heure',
        'prise_en_charge_at',
        'depart_ambulance_at',
        'arrivee_sur_place_at',
        'terminee_at',

        /*
        |--------------------------------------------------------------------------
        | Dates V2
        |--------------------------------------------------------------------------
        */
        'validee_at',
        'affectee_at',
        'annulee_at',
        'cloturee_at',

        /*
        |--------------------------------------------------------------------------
        | Autres
        |--------------------------------------------------------------------------
        */
        'telephone_contact',
        'point_rdv',
        'notes',
        'duree_trajet',
    ];

    protected $hidden = [
    'ambulance_id',
    'prise_en_charge_par',
    'etudiant_id',
];

    protected function casts(): array
    {
        return [
            'date_heure' =>
                'datetime',

            'prise_en_charge_at' =>
                'datetime',

            'depart_ambulance_at' =>
                'datetime',

            'arrivee_sur_place_at' =>
                'datetime',

            'terminee_at' =>
                'datetime',

            'validee_at' =>
                'datetime',

            'affectee_at' =>
                'datetime',

            'annulee_at' =>
                'datetime',

            'cloturee_at' =>
                'datetime',

            'latitude' =>
                'decimal:8',

            'longitude' =>
                'decimal:8',

            'precision_gps' =>
                'decimal:2',

            'duree_trajet' =>
                'float',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CONSTANTES V1
    |--------------------------------------------------------------------------
    */

    public const STATUTS_V1 = [
        'envoyee',
        'recue',
        'en_route',
        'arrivee',
        'terminee',
        'annulee',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONSTANTES V2
    |--------------------------------------------------------------------------
    */

    public const STATUTS_V2 = [
        'soumise',
        'validee',
        'en_dispatch',
        'en_attente_ressource',
        'affectee',
        'en_intervention',
        'cloturee',
        'annulee',
    ];

    public const STATUTS_V2_ACTIFS = [
        'soumise',
        'validee',
        'en_dispatch',
        'en_attente_ressource',
        'affectee',
        'en_intervention',
    ];

    /*
    |--------------------------------------------------------------------------
    | NIVEAUX D'URGENCE
    |--------------------------------------------------------------------------
    */

    public const NIVEAUX_URGENCE = [
        'normale',
        'elevee',
        'critique',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS V1
    |--------------------------------------------------------------------------
    */

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(
            Etudiant::class,
            'etudiant_id'
        );
    }

    public function ambulance(): BelongsTo
    {
        return $this->belongsTo(
            Ambulance::class,
            'ambulance_id'
        );
    }

    public function priseEnChargePar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'prise_en_charge_par'
        );
    }

    public function historique(): HasMany
    {
        return $this->hasMany(
            HistoriqueAlerte::class,
            'alerte_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS V2
    |--------------------------------------------------------------------------
    */

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'demandeur_user_id'
        );
    }

    public function firstAidSessions(): HasMany
    {
        return $this->hasMany(FirstAidSession::class);
    }

    public function victimeEtudiant(): BelongsTo
    {
        return $this->belongsTo(
            Etudiant::class,
            'victime_etudiant_id'
        );
    }

    /**
     * Une alerte peut générer plusieurs tentatives
     * d'intervention en cas de refus ou de re-dispatch.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(
            Intervention::class,
            'alerte_id'
        );
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(
            Notification::class,
            'alerte_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ÉVALUATIONS DE TRIAGE
    |--------------------------------------------------------------------------
    */

    /**
     * Historique complet des évaluations.
     *
     * On conserve volontairement toutes les évaluations :
     * - pré-triage automatique initial ;
     * - futures réévaluations humaines.
     */
    public function evaluationsTriage(): HasMany
    {
        return $this->hasMany(
            EvaluationTriage::class,
            'alerte_id'
        );
    }

    /**
     * Première évaluation enregistrée.
     *
     * Dans le workflow actuel, il s'agit normalement
     * du pré-triage automatique effectué à la création.
     */
    public function evaluationTriageInitiale(): HasOne
    {
        return $this
            ->hasOne(
                EvaluationTriage::class,
                'alerte_id'
            )
            ->oldestOfMany();
    }

    /**
     * Dernière évaluation connue.
     *
     * Elle deviendra particulièrement utile lorsque
     * les réévaluations humaines seront ajoutées.
     */
    public function derniereEvaluationTriage(): HasOne
    {
        return $this
            ->hasOne(
                EvaluationTriage::class,
                'alerte_id'
            )
            ->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES V1 - COMPATIBILITÉ
    |--------------------------------------------------------------------------
    */

    public function scopeEnCours($query)
    {
        return $query->whereIn(
            'statut',
            [
                'envoyee',
                'recue',
                'en_route',
                'arrivee',
            ]
        );
    }

    public function scopeTerminees($query)
    {
        return $query->where(
            'statut',
            'terminee'
        );
    }

    public function scopeAnnulees($query)
    {
        return $query->where(
            'statut',
            'annulee'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES V2
    |--------------------------------------------------------------------------
    */

    public function scopeV2Actives($query)
    {
        return $query->whereIn(
            'statut_v2',
            self::STATUTS_V2_ACTIFS
        );
    }

    public function scopeEnDispatch($query)
    {
        return $query->where(
            'statut_v2',
            'en_dispatch'
        );
    }

    public function scopeEnAttenteRessource($query)
    {
        return $query->where(
            'statut_v2',
            'en_attente_ressource'
        );
    }

    public function scopeAffectees($query)
    {
        return $query->where(
            'statut_v2',
            'affectee'
        );
    }

    public function scopeEnIntervention($query)
    {
        return $query->where(
            'statut_v2',
            'en_intervention'
        );
    }

    public function scopeCloturees($query)
    {
        return $query->where(
            'statut_v2',
            'cloturee'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES MÉDICAUX
    |--------------------------------------------------------------------------
    */

    public function scopeUrgentes($query)
    {
        return $query->where(
            function ($query) {
                $query
                    ->whereIn(
                        'niveau_evalue',
                        [
                            'elevee',
                            'critique',
                        ]
                    )
                    ->orWhere(
                        function ($query) {
                            $query
                                ->whereNull(
                                    'niveau_evalue'
                                )
                                ->whereIn(
                                    'niveau_signale',
                                    [
                                        'elevee',
                                        'critique',
                                    ]
                                );
                        }
                    )
                    ->orWhere(
                        function ($query) {
                            $query
                                ->whereNull(
                                    'niveau_evalue'
                                )
                                ->whereNull(
                                    'niveau_signale'
                                )
                                ->whereIn(
                                    'niveau_urgence',
                                    [
                                        'elevee',
                                        'critique',
                                    ]
                                );
                        }
                    );
            }
        );
    }

    public function scopeCritiques($query)
    {
        return $query->where(
            function ($query) {
                $query
                    ->where(
                        'niveau_evalue',
                        'critique'
                    )
                    ->orWhere(
                        function ($query) {
                            $query
                                ->whereNull(
                                    'niveau_evalue'
                                )
                                ->where(
                                    'niveau_signale',
                                    'critique'
                                );
                        }
                    )
                    ->orWhere(
                        function ($query) {
                            $query
                                ->whereNull(
                                    'niveau_evalue'
                                )
                                ->whereNull(
                                    'niveau_signale'
                                )
                                ->where(
                                    'niveau_urgence',
                                    'critique'
                                );
                        }
                    );
            }
        );
    }

    public function scopePeriode(
        $query,
        $debut,
        $fin
    ) {
        return $query->whereBetween(
            'date_heure',
            [
                $debut,
                $fin,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER V2
    |--------------------------------------------------------------------------
    */

    public function aUneInterventionActive(): bool
    {
        return $this
            ->interventions()
            ->actives()
            ->exists();
    }

    public function interventionActive(): ?Intervention
    {
        return $this
            ->interventions()
            ->actives()
            ->latest(
                'affectee_at'
            )
            ->first();
    }

    public function estActiveV2(): bool
    {
        return in_array(
            $this->statut_v2,
            self::STATUTS_V2_ACTIFS,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS MÉDICAUX
    |--------------------------------------------------------------------------
    */

    public function getNiveauEffectifAttribute(): string
    {
        return $this->niveau_evalue
            ?? $this->niveau_signale
            ?? $this->niveau_urgence
            ?? 'normale';
    }

    public function getVictimeNomCompletAttribute(): string
    {
        if (
            $this->victimeEtudiant
        ) {
            return $this
                ->victimeEtudiant
                ->full_name;
        }

        $nom =
            trim(
                ($this->victime_prenom ?? '')
                . ' '
                . ($this->victime_nom ?? '')
            );

        return $nom !== ''
            ? $nom
            : 'Victime non identifiée';
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS STATUT V1
    |--------------------------------------------------------------------------
    */

    public function getStatutLabelAttribute(): string
    {
        return match (
            $this->statut
        ) {
            'envoyee' =>
                'Envoyée',

            'recue' =>
                'Reçue',

            'en_route' =>
                'En route',

            'arrivee' =>
                'Arrivée',

            'terminee' =>
                'Terminée',

            'annulee' =>
                'Annulée',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->statut
                        ?? ''
                    )
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS STATUT V2
    |--------------------------------------------------------------------------
    */

    public function getStatutV2LabelAttribute(): string
    {
        return match (
            $this->statut_v2
        ) {
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'Recherche d’une ambulance',

            'en_attente_ressource' =>
                'En attente d’une ressource',

            'affectee' =>
                'Ambulance affectée',

            'en_intervention' =>
                'Intervention en cours',

            'cloturee' =>
                'Clôturée',

            'annulee' =>
                'Annulée',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->statut_v2
                        ?? ''
                    )
                ),
        };
    }

    public function getNiveauUrgenceLabelAttribute(): string
    {
        return match (
            $this->niveau_effectif
        ) {
            'normale' =>
                'Normale',

            'elevee' =>
                'Élevée',

            'critique' =>
                'Critique',

            default =>
                ucfirst(
                    $this->niveau_effectif
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES / TEMPS
    |--------------------------------------------------------------------------
    */

    public function getTempsReponseAttribute(): ?float
    {
        if (
            !$this->prise_en_charge_at
            ||
            !$this->date_heure
        ) {
            return null;
        }

        return $this
            ->date_heure
            ->diffInMinutes(
                $this->prise_en_charge_at
            );
    }
}
