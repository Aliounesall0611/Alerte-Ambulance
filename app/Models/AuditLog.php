<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    protected $table =
        'audit_logs';

    public $timestamps =
        false;

    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CHAMPS SENSIBLES
    |--------------------------------------------------------------------------
    |
    | Comparaison insensible à la casse.
    |
    */

    private const CHAMPS_SENSIBLES = [
    /*
    |--------------------------------------------------------------------------
    | MOTS DE PASSE
    |--------------------------------------------------------------------------
    */

    'password',
    'password_confirmation',

    'current_password',
    'current_password_email',

    'new_password',
    'new_password_confirmation',

    'password_current',

    /*
    |--------------------------------------------------------------------------
    | TOKENS AUTHENTIFICATION
    |--------------------------------------------------------------------------
    */

    'remember_token',

    'token',
    'access_token',
    'refresh_token',

    'api_token',

    'plain_text_token',
    'personal_access_token',

    'reset_token',

    'csrf_token',
    'xsrf_token',

    /*
    |--------------------------------------------------------------------------
    | SESSION / HTTP
    |--------------------------------------------------------------------------
    */

    'authorization',

    'cookie',
    'set_cookie',
    'set-cookie',

    'session_id',
    'session_token',

    /*
    |--------------------------------------------------------------------------
    | SECRETS / CLÉS
    |--------------------------------------------------------------------------
    */

    'secret',
    'client_secret',

    'api_key',
    'private_key',
    'encryption_key',

    /*
    |--------------------------------------------------------------------------
    | LARAVEL
    |--------------------------------------------------------------------------
    */

    'app_key',

    /*
    |--------------------------------------------------------------------------
    | PUSHER
    |--------------------------------------------------------------------------
    */

    'pusher_app_secret',
    'pusher_secret',

    /*
    |--------------------------------------------------------------------------
    | AWS
    |--------------------------------------------------------------------------
    */

    'aws_secret_access_key',

    /*
    |--------------------------------------------------------------------------
    | BASE DE DONNÉES
    |--------------------------------------------------------------------------
    */

    'database_url',
    'db_password',

    /*
    |--------------------------------------------------------------------------
    | SUPABASE
    |--------------------------------------------------------------------------
    */

    'supabase_key',
    'supabase_anon_key',
    'supabase_service_role_key',
];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'old_values' =>
                'array',

            'new_values' =>
                'array',

            'created_at' =>
                'datetime',
        ];
    }

    /*
|--------------------------------------------------------------------------
| PROTECTION GLOBALE AVANT SAUVEGARDE
|--------------------------------------------------------------------------
|
| Défense en profondeur.
|
| Même si un développeur utilise accidentellement :
|
| AuditLog::create(...)
|
| au lieu de :
|
| AuditLog::enregistrer(...)
|
| les données sensibles seront quand même supprimées.
|
*/

protected static function booted(): void
{
    static::saving(
        function (AuditLog $auditLog): void {
            /*
             * Nettoyage récursif systématique.
             */

            $auditLog->old_values =
                self::nettoyerValeursAudit(
                    $auditLog->old_values
                );

            $auditLog->new_values =
                self::nettoyerValeursAudit(
                    $auditLog->new_values
                );

            /*
             * Normalisation des champs texte principaux.
             */

            if (
                is_string(
                    $auditLog->action
                )
            ) {
                $auditLog->action =
                    trim(
                        $auditLog->action
                    );
            }

            if (
                is_string(
                    $auditLog->entity_type
                )
            ) {
                $auditLog->entity_type =
                    trim(
                        $auditLog->entity_type
                    );
            }

            /*
             * Protection contre un User-Agent
             * anormalement volumineux.
             */

            $auditLog->user_agent =
                self::limiterUserAgent(
                    $auditLog->user_agent
                );
        }
    );
}

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAction(
        $query,
        string $action
    ) {
        return $query->where(
            'action',
            $action
        );
    }

    public function scopeEntity(
        $query,
        string $type,
        ?int $id = null
    ) {
        $query->where(
            'entity_type',
            $type
        );

        if ($id !== null) {
            $query->where(
                'entity_id',
                $id
            );
        }

        return $query;
    }

    public function scopePeriode(
        $query,
        $debut,
        $fin
    ) {
        return $query->whereBetween(
            'created_at',
            [
                $debut,
                $fin,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT
    |--------------------------------------------------------------------------
    */

    public static function enregistrer(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): self {
        $request =
            app()->runningInConsole()
                ? null
                : request();

        return self::create([
            'user_id' =>
                $user?->id
                ?? auth()->id(),

            'action' =>
                trim(
                    $action
                ),

            'entity_type' =>
                trim(
                    $entityType
                ),

            'entity_id' =>
                $entityId,

            /*
             * Toujours filtrer avant stockage.
             */
            'old_values' =>
                self::nettoyerValeursAudit(
                    $oldValues
                ),

            'new_values' =>
                self::nettoyerValeursAudit(
                    $newValues
                ),

            'ip_address' =>
                $request?->ip(),

            /*
             * On limite volontairement la taille.
             *
             * Le User-Agent n'a pas besoin d'être conservé
             * sans limite.
             */
            'user_agent' =>
                self::limiterUserAgent(
                    $request?->userAgent()
                ),

            'created_at' =>
                now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | NETTOYAGE RÉCURSIF
    |--------------------------------------------------------------------------
    */

    private static function nettoyerValeursAudit(
        ?array $values
    ): ?array {
        if ($values === null) {
            return null;
        }

        $cleaned = [];

        foreach (
            $values as $key => $value
        ) {
            $keyString =
                is_string($key)
                    ? mb_strtolower(
                        trim($key)
                    )
                    : null;

            /*
             * Champ explicitement sensible.
             */
            if (
                $keyString !== null
                &&
                self::estChampSensible(
                    $keyString
                )
            ) {
                $cleaned[$key] =
                    '[REDACTED]';

                continue;
            }

            /*
             * Tableau imbriqué.
             */
            if (is_array($value)) {
                $cleaned[$key] =
                    self::nettoyerValeursAudit(
                        $value
                    );

                continue;
            }

            /*
             * Objets :
             *
             * On évite de sérialiser arbitrairement
             * une instance complète contenant potentiellement
             * des propriétés sensibles.
             */
            if (is_object($value)) {
                $cleaned[$key] =
                    '[OBJECT]';

                continue;
            }

            /*
             * Ressources PHP :
             * jamais sérialisées dans l'audit.
             */
            if (is_resource($value)) {
                $cleaned[$key] =
                    '[RESOURCE]';

                continue;
            }

            /*
             * Valeur ordinaire.
             */
            $cleaned[$key] =
                self::limiterValeur(
                    $value
                );
        }

        return $cleaned;
    }

    /*
    |--------------------------------------------------------------------------
    | CHAMP SENSIBLE ?
    |--------------------------------------------------------------------------
    */

    private static function estChampSensible(
        string $key
    ): bool {
        /*
         * Uniformiser :
         *
         * current-password
         * current.password
         *
         * deviennent par exemple :
         *
         * current_password
         */
        $normalized =
            str_replace(
                [
                    '-',
                    '.',
                    ' ',
                ],
                '_',
                mb_strtolower(
                    $key
                )
            );

        if (
            in_array(
                $normalized,
                self::CHAMPS_SENSIBLES,
                true
            )
        ) {
            return true;
        }

        /*
         * Protection complémentaire pour les noms
         * de champs explicitement liés aux secrets.
         *
         * On reste volontairement ciblé afin de ne pas
         * masquer des données métier ordinaires.
         */
        foreach (
            [
    'password',

    'secret',

    /*
     * Couvre par exemple :
     *
     * reset_token
     * csrf_token
     * bearer_token
     * api_token
     * refresh_token
     */
    'token',

    'authorization',

    /*
     * Couvre :
     *
     * cookie
     * set_cookie
     */
    'cookie',

    /*
     * Couvre :
     *
     * api_key
     * stripe_api_key
     * external_api_key
     */
    'api_key',

    'private_key',

    'session_id',
] as $fragment
        ) {
            if (
                str_contains(
                    $normalized,
                    $fragment
                )
            ) {
                return true;
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | LIMITER UNE VALEUR
    |--------------------------------------------------------------------------
    */

    private static function limiterValeur(
        mixed $value
    ): mixed {
        if (!is_string($value)) {
            return $value;
        }

        /*
         * Évite qu'une valeur anormalement volumineuse
         * ne gonfle inutilement les journaux d'audit.
         */
        if (
            mb_strlen(
                $value
            ) <= 5000
        ) {
            return $value;
        }

        return
            mb_substr(
                $value,
                0,
                5000
            )
            . '… [TRUNCATED]';
    }

    /*
    |--------------------------------------------------------------------------
    | USER AGENT
    |--------------------------------------------------------------------------
    */

    private static function limiterUserAgent(
        ?string $userAgent
    ): ?string {
        if ($userAgent === null) {
            return null;
        }

        $userAgent =
            trim(
                $userAgent
            );

        if ($userAgent === '') {
            return null;
        }

        return mb_substr(
            $userAgent,
            0,
            500
        );
    }
}