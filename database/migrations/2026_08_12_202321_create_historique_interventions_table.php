<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'historique_interventions',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('intervention_id')
                    ->constrained('interventions')
                    ->restrictOnDelete();

                $table->foreignId('modifie_par_user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->string(
                    'ancien_statut',
                    30
                )->nullable();

                $table->string(
                    'nouveau_statut',
                    30
                );

                $table->text('commentaire')
                    ->nullable();

                $table->decimal(
                    'latitude',
                    10,
                    8
                )->nullable();

                $table->decimal(
                    'longitude',
                    11,
                    8
                )->nullable();

                $table->timestampTz('created_at')
                    ->useCurrent();

                $table->index(
                    [
                        'intervention_id',
                        'created_at'
                    ],
                    'historique_interventions_date_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'historique_interventions'
        );
    }
};