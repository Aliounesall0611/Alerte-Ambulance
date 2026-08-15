<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Cette migration est volontairement idempotente.
     *
     * Les colonnes V2 peuvent déjà exister car elles ont été
     * introduites par une migration antérieure.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | STATUT TECHNIQUE
        |--------------------------------------------------------------------------
        */

        if (
            !Schema::hasColumn(
                'ambulances',
                'statut_technique'
            )
        ) {
            Schema::table(
                'ambulances',
                function (Blueprint $table) {
                    $table
                        ->enum(
                            'statut_technique',
                            [
                                'operationnelle',
                                'maintenance',
                                'hors_service',
                            ]
                        )
                        ->default('operationnelle');
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUT DE DISPONIBILITÉ
        |--------------------------------------------------------------------------
        */

        if (
            !Schema::hasColumn(
                'ambulances',
                'statut_disponibilite'
            )
        ) {
            Schema::table(
                'ambulances',
                function (Blueprint $table) {
                    $table
                        ->enum(
                            'statut_disponibilite',
                            [
                                'disponible',
                                'en_intervention',
                                'indisponible',
                            ]
                        )
                        ->default('disponible');
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATE DE DERNIÈRE POSITION GPS
        |--------------------------------------------------------------------------
        */

        if (
            !Schema::hasColumn(
                'ambulances',
                'position_updated_at'
            )
        ) {
            Schema::table(
                'ambulances',
                function (Blueprint $table) {
                    $table
                        ->timestampTz(
                            'position_updated_at'
                        )
                        ->nullable();
                }
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * IMPORTANT :
     *
     * On ne supprime volontairement aucune colonne ici.
     *
     * Ces colonnes existaient déjà dans certaines installations
     * avant l'exécution de cette migration. Les supprimer lors
     * d'un rollback pourrait donc détruire des colonnes appartenant
     * à une migration antérieure.
     */
    public function down(): void
    {
        //
    }
};
