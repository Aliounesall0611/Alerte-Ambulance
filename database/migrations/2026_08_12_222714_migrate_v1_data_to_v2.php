<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Migration des données historiques V1 vers la structure V2.
     *
     * IMPORTANT :
     * - Cette migration ne supprime aucune ancienne colonne V1.
     * - Elle conserve donc la compatibilité avec l'application actuelle.
     * - La suppression des anciens champs se fera beaucoup plus tard.
     */
    public function up(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. MIGRER LES STATUTS DES AMBULANCES
            |--------------------------------------------------------------------------
            |
            | V1 :
            | disponible
            | en_service
            | hors_service
            | en_maintenance
            |
            | V2 :
            | statut_technique
            | statut_disponibilite
            |
            */

            DB::table('ambulances')
                ->orderBy('id')
                ->chunkById(100, function ($ambulances) {

                    foreach ($ambulances as $ambulance) {

                        [$statutTechnique, $statutDisponibilite] =
                            match ($ambulance->statut) {

                                'disponible' => [
                                    'operationnelle',
                                    'disponible',
                                ],

                                'en_service' => [
                                    'operationnelle',
                                    'en_intervention',
                                ],

                                'hors_service' => [
                                    'hors_service',
                                    'disponible',
                                ],

                                'en_maintenance' => [
                                    'maintenance',
                                    'disponible',
                                ],

                                default => [
                                    'operationnelle',
                                    'disponible',
                                ],
                            };

                        DB::table('ambulances')
                            ->where('id', $ambulance->id)
                            ->update([
                                'statut_technique' =>
                                    $statutTechnique,

                                'statut_disponibilite' =>
                                    $statutDisponibilite,
                            ]);
                    }
                });


            /*
            |--------------------------------------------------------------------------
            | 2. MIGRER LES ALERTES V1
            |--------------------------------------------------------------------------
            */

            DB::table('alertes')
                ->orderBy('id')
                ->chunkById(100, function ($alertes) {

                    foreach ($alertes as $alerte) {

                        $etudiant = DB::table('etudiants')
                            ->where('id', $alerte->etudiant_id)
                            ->first();

                        if (!$etudiant) {
                            continue;
                        }

                        /*
                         * Référence stable pour les anciennes alertes.
                         *
                         * Exemple :
                         * ALT-V1-000001
                         */
                        $reference = sprintf(
                            'ALT-V1-%06d',
                            $alerte->id
                        );

                        /*
                         * La V1 ne stockait pas explicitement
                         * "qui a créé l'alerte".
                         *
                         * Dans la plupart des cas, l'étudiant lié à
                         * l'alerte est également le demandeur.
                         *
                         * On utilise donc son user_id comme meilleure
                         * information disponible.
                         */
                        $demandeurUserId =
                            $etudiant->user_id ?? null;

                        /*
                         * La victime V1 correspond à l'étudiant
                         * référencé par etudiant_id.
                         */
                        $victimeEtudiantId =
                            $etudiant->id;

                        /*
                         * Par défaut, dans l'ancien système,
                         * l'alerte était liée directement à l'étudiant.
                         */
                        $victimeType = 'soi_meme';

                        DB::table('alertes')
                            ->where('id', $alerte->id)
                            ->update([
                                'reference' =>
                                    $reference,

                                'demandeur_user_id' =>
                                    $demandeurUserId,

                                'victime_etudiant_id' =>
                                    $victimeEtudiantId,

                                'victime_type' =>
                                    $victimeType,

                                'victime_nom' =>
                                    $etudiant->nom,

                                'victime_prenom' =>
                                    $etudiant->prenom,

                                /*
                                 * La V1 ne possédait pas encore
                                 * de type d'urgence structuré.
                                 *
                                 * On ne devine pas depuis la description.
                                 */
                                'type_urgence' =>
                                    'autre',

                                /*
                                 * Le niveau déclaré en V1 devient
                                 * le niveau signalé de la V2.
                                 */
                                'niveau_signale' =>
                                    $alerte->niveau_urgence,

                                /*
                                 * Aucun professionnel ne l'avait
                                 * explicitement réévalué dans la V1.
                                 */
                                'niveau_evalue' =>
                                    null,

                                /*
                                 * La prise en charge V1 correspond
                                 * le mieux à l'affectation V2.
                                 */
                                'affectee_at' =>
                                    $alerte->prise_en_charge_at,

                                /*
                                 * Une alerte terminée possède déjà
                                 * un timestamp explicite.
                                 */
                                'cloturee_at' =>
                                    $alerte->terminee_at,

                                /*
                                 * La V1 ne possédait pas de timestamp
                                 * dédié pour l'annulation.
                                 */
                                'annulee_at' =>
                                    null,

                                /*
                                 * Pas de véritable étape de validation
                                 * en V1.
                                 */
                                'validee_at' =>
                                    null,
                            ]);
                    }
                });


            /*
            |--------------------------------------------------------------------------
            | 3. CRÉER LES INTERVENTIONS À PARTIR DES ALERTES V1
            |--------------------------------------------------------------------------
            |
            | Une intervention est créée uniquement lorsqu'on possède :
            |
            | - une ambulance
            | - un ambulancier
            |
            */

            DB::table('alertes')
                ->whereNotNull('ambulance_id')
                ->whereNotNull('prise_en_charge_par')
                ->orderBy('id')
                ->chunkById(100, function ($alertes) {

                    foreach ($alertes as $alerte) {

                        /*
                         * Vérifier que l'ambulance existe encore.
                         */
                        $ambulanceExiste =
                            DB::table('ambulances')
                                ->where(
                                    'id',
                                    $alerte->ambulance_id
                                )
                                ->exists();

                        if (!$ambulanceExiste) {
                            continue;
                        }

                        /*
                         * Vérifier que l'ambulancier existe.
                         */
                        $ambulancier =
                            DB::table('users')
                                ->where(
                                    'id',
                                    $alerte->prise_en_charge_par
                                )
                                ->first();

                        if (!$ambulancier) {
                            continue;
                        }

                        /*
                         * Empêcher la création en double.
                         */
                        $interventionExistante =
                            DB::table('interventions')
                                ->where(
                                    'alerte_id',
                                    $alerte->id
                                )
                                ->exists();

                        if ($interventionExistante) {
                            continue;
                        }

                        $statutIntervention =
                            match ($alerte->statut) {

                                'envoyee' =>
                                    'affectee',

                                'recue' =>
                                    'acceptee',

                                'en_route' =>
                                    'en_route',

                                'arrivee' =>
                                    'sur_place',

                                'terminee' =>
                                    'terminee',

                                'annulee' =>
                                    'annulee',

                                default =>
                                    'affectee',
                            };

                        $referenceIntervention =
                            sprintf(
                                'INT-V1-%06d',
                                $alerte->id
                            );

                        $interventionId =
                            DB::table('interventions')
                                ->insertGetId([
                                    'reference' =>
                                        $referenceIntervention,

                                    'alerte_id' =>
                                        $alerte->id,

                                    'ambulance_id' =>
                                        $alerte->ambulance_id,

                                    'ambulancier_user_id' =>
                                        $alerte->prise_en_charge_par,

                                    /*
                                     * La V1 ne stockait pas séparément
                                     * la personne ayant décidé
                                     * l'affectation.
                                     */
                                    'affectee_par_user_id' =>
                                        null,

                                    /*
                                     * La V1 utilisait majoritairement
                                     * l'affectation automatique à la
                                     * première ambulance disponible.
                                     */
                                    'mode_affectation' =>
                                        'automatique',

                                    'statut' =>
                                        $statutIntervention,

                                    'score_dispatch' =>
                                        null,

                                    'distance_estimee_km' =>
                                        null,

                                    /*
                                     * La durée trajet V1 était déjà
                                     * exprimée en minutes.
                                     */
                                    'duree_estimee_min' =>
                                        $alerte->duree_trajet,

                                    'eta_at' =>
                                        null,

                                    'motif_refus' =>
                                        null,

                                    'motif_annulation' =>
                                        $alerte->statut === 'annulee'
                                            ? $alerte->notes
                                            : null,

                                    'notes_intervention' =>
                                        $alerte->notes,

                                    'destination' =>
                                        null,

                                    /*
                                     * La V1 n'avait pas de timestamp
                                     * d'affectation séparé.
                                     */
                                    'affectee_at' =>
                                        $alerte->prise_en_charge_at
                                        ?? $alerte->date_heure,

                                    'acceptee_at' =>
                                        $alerte->prise_en_charge_at,

                                    'refusee_at' =>
                                        null,

                                    'depart_at' =>
                                        $alerte->depart_ambulance_at,

                                    'arrivee_at' =>
                                        $alerte->arrivee_sur_place_at,

                                    /*
                                     * La V1 ne distinguait pas encore
                                     * arrivée et prise en charge médicale.
                                     */
                                    'prise_en_charge_at' =>
                                        null,

                                    'transport_at' =>
                                        null,

                                    'terminee_at' =>
                                        $alerte->terminee_at,

                                    /*
                                     * Pas de timestamp d'annulation V1.
                                     */
                                    'annulee_at' =>
                                        null,

                                    'created_at' =>
                                        $alerte->created_at
                                        ?? now(),

                                    'updated_at' =>
                                        $alerte->updated_at
                                        ?? now(),
                                ]);

                        /*
                         * Importer l'historique que l'on peut
                         * réellement reconstruire.
                         */
                        self::migrerHistoriqueIntervention(
                            $interventionId,
                            $alerte
                        );
                    }
                });


            /*
            |--------------------------------------------------------------------------
            | 4. IMPORTER LES CHAUFFEURS ACTUELS COMME SERVICES ACTIFS
            |--------------------------------------------------------------------------
            |
            | La V1 utilisait ambulances.chauffeur_id.
            |
            | Dans la V2 :
            |
            | ambulance
            |     ↓
            | affectations_service
            |
            */

            DB::table('ambulances')
                ->whereNotNull('chauffeur_id')
                ->orderBy('id')
                ->chunkById(100, function ($ambulances) {

                    foreach ($ambulances as $ambulance) {

                        $user = DB::table('users')
                            ->where(
                                'id',
                                $ambulance->chauffeur_id
                            )
                            ->first();

                        if (!$user) {
                            continue;
                        }

                        /*
                         * Uniquement les utilisateurs ambulanciers.
                         */
                        if ($user->role !== 'ambulancier') {
                            continue;
                        }

                        /*
                         * Vérifier qu'une affectation équivalente
                         * n'existe pas déjà.
                         */
                        $existe =
                            DB::table('affectations_service')
                                ->where(
                                    'ambulance_id',
                                    $ambulance->id
                                )
                                ->where(
                                    'ambulancier_user_id',
                                    $ambulance->chauffeur_id
                                )
                                ->where(
                                    'statut',
                                    'actif'
                                )
                                ->exists();

                        if ($existe) {
                            continue;
                        }

                        DB::table('affectations_service')
                            ->insert([
                                'ambulance_id' =>
                                    $ambulance->id,

                                'ambulancier_user_id' =>
                                    $ambulance->chauffeur_id,

                                /*
                                 * Nous ne connaissons pas le début réel
                                 * de l'ancien service.
                                 *
                                 * La migration devient donc le début
                                 * officiel de l'affectation V2.
                                 */
                                'debut_service' =>
                                    now(),

                                'fin_service' =>
                                    null,

                                'statut' =>
                                    'actif',

                                'created_at' =>
                                    now(),

                                'updated_at' =>
                                    now(),
                            ]);
                    }
                });


            /*
            |--------------------------------------------------------------------------
            | 5. MIGRER LES ÉQUIPEMENTS JSON DES AMBULANCES
            |--------------------------------------------------------------------------
            |
            | V1 :
            |
            | ambulances.equipements = JSON
            |
            | V2 :
            |
            | equipements
            | ambulance_equipement
            |
            */

            DB::table('ambulances')
                ->whereNotNull('equipements')
                ->orderBy('id')
                ->chunkById(100, function ($ambulances) {

                    foreach ($ambulances as $ambulance) {

                        $equipements =
                            json_decode(
                                $ambulance->equipements,
                                true
                            );

                        if (!is_array($equipements)) {
                            continue;
                        }

                        foreach ($equipements as $key => $value) {

                            $nom = null;
                            $quantite = 1;

                            /*
                             * Format V1 classique :
                             *
                             * [
                             *   "brancard",
                             *   "oxygene"
                             * ]
                             */
                            if (is_string($value)) {
                                $nom = trim($value);
                            }

                            /*
                             * Support également :
                             *
                             * {
                             *   "oxygene": 2,
                             *   "brancard": 1
                             * }
                             */
                            elseif (
                                is_string($key)
                                && is_numeric($value)
                            ) {
                                $nom = trim($key);

                                $quantite = max(
                                    1,
                                    (int) $value
                                );
                            }

                            if (!$nom) {
                                continue;
                            }

                            $code = strtoupper(
                                Str::slug(
                                    $nom,
                                    '_'
                                )
                            );

                            /*
                             * Limite définie par VARCHAR(50).
                             */
                            $code = substr(
                                $code,
                                0,
                                50
                            );

                            if ($code === '') {
                                continue;
                            }

                            $equipement =
                                DB::table('equipements')
                                    ->where(
                                        'code',
                                        $code
                                    )
                                    ->first();

                            if (!$equipement) {

                                $equipementId =
                                    DB::table('equipements')
                                        ->insertGetId([
                                            'code' =>
                                                $code,

                                            'nom' =>
                                                $nom,

                                            'categorie' =>
                                                null,

                                            'description' =>
                                                'Équipement importé depuis la V1.',

                                            'is_active' =>
                                                true,

                                            'created_at' =>
                                                now(),

                                            'updated_at' =>
                                                now(),
                                        ]);

                            } else {
                                $equipementId =
                                    $equipement->id;
                            }

                            $pivotExiste =
                                DB::table(
                                    'ambulance_equipement'
                                )
                                    ->where(
                                        'ambulance_id',
                                        $ambulance->id
                                    )
                                    ->where(
                                        'equipement_id',
                                        $equipementId
                                    )
                                    ->exists();

                            if (!$pivotExiste) {
                                DB::table(
                                    'ambulance_equipement'
                                )->insert([
                                    'ambulance_id' =>
                                        $ambulance->id,

                                    'equipement_id' =>
                                        $equipementId,

                                    'quantite' =>
                                        $quantite,

                                    'etat' =>
                                        'operationnel',
                                ]);
                            }
                        }
                    }
                });
        });
    }


    /**
     * Reconstruire l'historique d'une ancienne intervention
     * avec uniquement les timestamps réellement disponibles
     * dans la V1.
     */
    private static function migrerHistoriqueIntervention(
        int $interventionId,
        object $alerte
    ): void {
        /*
         * Affectation / prise en charge.
         */
        if ($alerte->prise_en_charge_at) {

            DB::table('historique_interventions')
                ->insert([
                    'intervention_id' =>
                        $interventionId,

                    'modifie_par_user_id' =>
                        $alerte->prise_en_charge_par,

                    'ancien_statut' =>
                        null,

                    'nouveau_statut' =>
                        'acceptee',

                    'commentaire' =>
                        'État importé depuis la V1.',

                    'latitude' =>
                        null,

                    'longitude' =>
                        null,

                    'created_at' =>
                        $alerte->prise_en_charge_at,
                ]);
        }

        /*
         * Départ de l'ambulance.
         */
        if ($alerte->depart_ambulance_at) {

            DB::table('historique_interventions')
                ->insert([
                    'intervention_id' =>
                        $interventionId,

                    'modifie_par_user_id' =>
                        $alerte->prise_en_charge_par,

                    'ancien_statut' =>
                        'acceptee',

                    'nouveau_statut' =>
                        'en_route',

                    'commentaire' =>
                        'État importé depuis la V1.',

                    'latitude' =>
                        null,

                    'longitude' =>
                        null,

                    'created_at' =>
                        $alerte->depart_ambulance_at,
                ]);
        }

        /*
         * Arrivée sur place.
         */
        if ($alerte->arrivee_sur_place_at) {

            DB::table('historique_interventions')
                ->insert([
                    'intervention_id' =>
                        $interventionId,

                    'modifie_par_user_id' =>
                        $alerte->prise_en_charge_par,

                    'ancien_statut' =>
                        'en_route',

                    'nouveau_statut' =>
                        'sur_place',

                    'commentaire' =>
                        'État importé depuis la V1.',

                    'latitude' =>
                        $alerte->latitude,

                    'longitude' =>
                        $alerte->longitude,

                    'created_at' =>
                        $alerte->arrivee_sur_place_at,
                ]);
        }

        /*
         * Intervention terminée.
         */
        if ($alerte->terminee_at) {

            DB::table('historique_interventions')
                ->insert([
                    'intervention_id' =>
                        $interventionId,

                    'modifie_par_user_id' =>
                        $alerte->prise_en_charge_par,

                    'ancien_statut' =>
                        'sur_place',

                    'nouveau_statut' =>
                        'terminee',

                    'commentaire' =>
                        'État importé depuis la V1.',

                    'latitude' =>
                        null,

                    'longitude' =>
                        null,

                    'created_at' =>
                        $alerte->terminee_at,
                ]);
        }

        /*
         * Pour une ancienne alerte annulée, la V1 ne stockait
         * pas de véritable annulee_at.
         *
         * On conserve donc l'état sans inventer une date métier.
         */
        if (
            $alerte->statut === 'annulee'
            && !$alerte->terminee_at
        ) {
            DB::table('historique_interventions')
                ->insert([
                    'intervention_id' =>
                        $interventionId,

                    'modifie_par_user_id' =>
                        $alerte->prise_en_charge_par,

                    'ancien_statut' =>
                        null,

                    'nouveau_statut' =>
                        'annulee',

                    'commentaire' =>
                        'Intervention annulée dans la V1. La V1 ne possédait pas de timestamp dédié à l\'annulation.',

                    'latitude' =>
                        null,

                    'longitude' =>
                        null,

                    /*
                     * updated_at est utilisé uniquement comme
                     * date technique d'import.
                     */
                    'created_at' =>
                        $alerte->updated_at
                        ?? now(),
                ]);
        }
    }


    /**
     * Cette migration de données n'est volontairement
     * pas automatiquement réversible.
     */
    public function down(): void
    {
        /*
         * Ne rien supprimer ici.
         *
         * Après le passage en V2, supprimer automatiquement
         * des interventions, historiques ou équipements lors
         * d'un rollback pourrait détruire de nouvelles données
         * créées par l'application.
         */
    }
};