<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ambulances', function (Blueprint $table) {
            $table->string('statut_technique', 30)
                ->default('operationnelle');

            $table->string('statut_disponibilite', 30)
                ->default('disponible');

            $table->timestampTz('position_updated_at')
                ->nullable();

            $table->index(
                ['statut_technique', 'statut_disponibilite'],
                'ambulances_dispatch_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('ambulances', function (Blueprint $table) {
            $table->dropIndex(
                'ambulances_dispatch_status_index'
            );

            $table->dropColumn([
                'statut_technique',
                'statut_disponibilite',
                'position_updated_at',
            ]);
        });
    }
};