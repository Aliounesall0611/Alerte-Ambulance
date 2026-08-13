<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remplit statut_v2 pour les alertes provenant de la V1.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Vérification de sécurité
        |--------------------------------------------------------------------------
        |
        | Cette migration suppose que la colonne statut_v2 existe déjà.
        |
        */

        if (!Schema::hasColumn('alertes', 'statut_v2')) {
            throw new RuntimeException(
                'La colonne alertes.statut_v2 n’existe pas.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Migration des statuts V1 vers V2
        |--------------------------------------------------------------------------
        |
        | Correspondance :
        |
        | V1                  V2
        | ------------------------------------------------
        | envoyee       ->    soumise
        | recue         ->    affectee
        | en_route      ->    en_intervention
        | arrivee       ->    en_intervention
        | terminee      ->    cloturee
        | annulee       ->    annulee
        |
        */

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'envoyee')
            ->update([
                'statut_v2' => 'soumise',
            ]);

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'recue')
            ->update([
                'statut_v2' => 'affectee',
            ]);

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'en_route')
            ->update([
                'statut_v2' => 'en_intervention',
            ]);

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'arrivee')
            ->update([
                'statut_v2' => 'en_intervention',
            ]);

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'terminee')
            ->update([
                'statut_v2' => 'cloturee',
            ]);

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->where('statut', 'annulee')
            ->update([
                'statut_v2' => 'annulee',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Sécurité pour les éventuelles anciennes valeurs inconnues
        |--------------------------------------------------------------------------
        |
        | Normalement cette partie ne devrait rien modifier.
        | Mais si une ancienne alerte possède un statut non prévu,
        | elle sera considérée comme "soumise" plutôt que laissée à NULL.
        |
        */

        DB::table('alertes')
            ->whereNull('statut_v2')
            ->update([
                'statut_v2' => 'soumise',
            ]);
    }

    /**
     * Rollback.
     *
     * Cette migration ne supprime aucune colonne.
     * Elle remet seulement statut_v2 à NULL.
     */
    public function down(): void
    {
        /*
         * Attention :
         * ce rollback est acceptable pendant notre phase de migration,
         * car statut_v2 est encore une donnée dérivée de statut V1.
         */

        DB::table('alertes')
            ->update([
                'statut_v2' => null,
            ]);
    }
};