<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE UNIQUE INDEX IF NOT EXISTS
            uq_ambulance_intervention_active
            ON interventions (ambulance_id)
            WHERE statut IN (
                'affectee',
                'acceptee',
                'en_route',
                'sur_place',
                'prise_en_charge',
                'en_transport'
            )
        ");

        DB::statement("
            CREATE UNIQUE INDEX IF NOT EXISTS
            uq_ambulancier_intervention_active
            ON interventions (ambulancier_user_id)
            WHERE statut IN (
                'affectee',
                'acceptee',
                'en_route',
                'sur_place',
                'prise_en_charge',
                'en_transport'
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            DROP INDEX IF EXISTS
            uq_ambulance_intervention_active
        ");

        DB::statement("
            DROP INDEX IF EXISTS
            uq_ambulancier_intervention_active
        ");
    }
};