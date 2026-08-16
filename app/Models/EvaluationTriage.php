<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationTriage extends Model
{
    use HasFactory;

    protected $table =
        'evaluations_triage';

    protected $fillable = [
        'alerte_id',
        'type_evaluation',
        'evalue_par_user_id',

        'conscience',
        'respiration',

        'saignement_abondant',
        'douleur_intense',
        'traumatisme_majeur',

        'niveau_calcule',
        'version_algorithme',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'saignement_abondant' =>
                'boolean',

            'douleur_intense' =>
                'boolean',

            'traumatisme_majeur' =>
                'boolean',

            'created_at' =>
                'datetime',

            'updated_at' =>
                'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | TYPES D'ÉVALUATION
    |--------------------------------------------------------------------------
    */

    public const TYPE_AUTOMATIQUE =
        'automatique';

    public const TYPE_HUMAINE =
        'humaine';

    public const TYPES_EVALUATION = [
        self::TYPE_AUTOMATIQUE,
        self::TYPE_HUMAINE,
    ];

    /*
    |--------------------------------------------------------------------------
    | NIVEAUX
    |--------------------------------------------------------------------------
    */

    public const NIVEAU_NORMAL =
        'normale';

    public const NIVEAU_ELEVE =
        'elevee';

    public const NIVEAU_CRITIQUE =
        'critique';

    public const NIVEAUX = [
        self::NIVEAU_NORMAL,
        self::NIVEAU_ELEVE,
        self::NIVEAU_CRITIQUE,
    ];

    /*
    |--------------------------------------------------------------------------
    | CONSCIENCE
    |--------------------------------------------------------------------------
    */

    public const CONSCIENCE_NORMALE =
        'normale';

    public const CONSCIENCE_ALTEREE =
        'alteree';

    public const CONSCIENCE_INCONSCIENTE =
        'inconsciente';

    public const ETATS_CONSCIENCE = [
        self::CONSCIENCE_NORMALE,
        self::CONSCIENCE_ALTEREE,
        self::CONSCIENCE_INCONSCIENTE,
    ];

    /*
    |--------------------------------------------------------------------------
    | RESPIRATION
    |--------------------------------------------------------------------------
    */

    public const RESPIRATION_NORMALE =
        'normale';

    public const RESPIRATION_DIFFICILE =
        'difficile';

    public const RESPIRATION_ABSENTE_OU_ANORMALE =
        'absente_ou_anormale';

    public const ETATS_RESPIRATION = [
        self::RESPIRATION_NORMALE,
        self::RESPIRATION_DIFFICILE,
        self::RESPIRATION_ABSENTE_OU_ANORMALE,
    ];

    /*
    |--------------------------------------------------------------------------
    | VERSION DE L'ALGORITHME
    |--------------------------------------------------------------------------
    */

    public const VERSION_ALGORITHME =
        'v1';

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(
            Alerte::class,
            'alerte_id'
        );
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'evalue_par_user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAutomatiques($query)
    {
        return $query->where(
            'type_evaluation',
            self::TYPE_AUTOMATIQUE
        );
    }

    public function scopeHumaines($query)
    {
        return $query->where(
            'type_evaluation',
            self::TYPE_HUMAINE
        );
    }

    public function scopeCritiques($query)
    {
        return $query->where(
            'niveau_calcule',
            self::NIVEAU_CRITIQUE
        );
    }

    public function scopePourAlerte(
        $query,
        int $alerteId
    ) {
        return $query->where(
            'alerte_id',
            $alerteId
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES
    |--------------------------------------------------------------------------
    */

    public function estAutomatique(): bool
    {
        return
            $this->type_evaluation
            ===
            self::TYPE_AUTOMATIQUE;
    }

    public function estHumaine(): bool
    {
        return
            $this->type_evaluation
            ===
            self::TYPE_HUMAINE;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function getTypeEvaluationLabelAttribute(): string
    {
        return match (
            $this->type_evaluation
        ) {
            self::TYPE_AUTOMATIQUE =>
                'Pré-triage automatique',

            self::TYPE_HUMAINE =>
                'Réévaluation humaine',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->type_evaluation
                        ?? ''
                    )
                ),
        };
    }

    public function getNiveauLabelAttribute(): string
    {
        return match (
            $this->niveau_calcule
        ) {
            self::NIVEAU_NORMAL =>
                'Normale',

            self::NIVEAU_ELEVE =>
                'Élevée',

            self::NIVEAU_CRITIQUE =>
                'Critique',

            default =>
                ucfirst(
                    $this->niveau_calcule
                    ?? ''
                ),
        };
    }

    public function getConscienceLabelAttribute(): string
    {
        return match (
            $this->conscience
        ) {
            self::CONSCIENCE_NORMALE =>
                'Consciente et répond normalement',

            self::CONSCIENCE_ALTEREE =>
                'Réponses anormales ou confusion',

            self::CONSCIENCE_INCONSCIENTE =>
                'Ne répond pas',

            default =>
                'Non renseigné',
        };
    }

    public function getRespirationLabelAttribute(): string
    {
        return match (
            $this->respiration
        ) {
            self::RESPIRATION_NORMALE =>
                'Respiration normale',

            self::RESPIRATION_DIFFICILE =>
                'Respiration difficile',

            self::RESPIRATION_ABSENTE_OU_ANORMALE =>
                'Respiration absente ou très anormale',

            default =>
                'Non renseigné',
        };
    }

    public function getSaignementLabelAttribute(): string
    {
        return $this->saignement_abondant
            ? 'Oui'
            : 'Non';
    }

    public function getDouleurLabelAttribute(): string
    {
        return $this->douleur_intense
            ? 'Oui'
            : 'Non';
    }

    public function getTraumatismeLabelAttribute(): string
    {
        return $this->traumatisme_majeur
            ? 'Oui'
            : 'Non';
    }
}