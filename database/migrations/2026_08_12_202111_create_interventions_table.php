<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();

            $table->string('reference', 30)->unique();

            $table->foreignId('alerte_id')
                ->constrained('alertes')
                ->restrictOnDelete();

            $table->foreignId('ambulance_id')
                ->constrained('ambulances')
                ->restrictOnDelete();

            $table->foreignId('ambulancier_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('affectee_par_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('mode_affectation', 30)
                ->default('automatique');

            $table->string('statut', 30)
                ->default('affectee');

            $table->decimal('score_dispatch', 8, 3)
                ->nullable();

            $table->decimal('distance_estimee_km', 8, 2)
                ->nullable();

            $table->decimal('duree_estimee_min', 8, 2)
                ->nullable();

            $table->timestampTz('eta_at')->nullable();

            $table->text('motif_refus')->nullable();
            $table->text('motif_annulation')->nullable();
            $table->text('notes_intervention')->nullable();

            $table->string('destination')->nullable();

            $table->timestampTz('affectee_at')->useCurrent();

            $table->timestampTz('acceptee_at')->nullable();
            $table->timestampTz('refusee_at')->nullable();
            $table->timestampTz('depart_at')->nullable();
            $table->timestampTz('arrivee_at')->nullable();
            $table->timestampTz('prise_en_charge_at')->nullable();
            $table->timestampTz('transport_at')->nullable();
            $table->timestampTz('terminee_at')->nullable();
            $table->timestampTz('annulee_at')->nullable();

            $table->timestampsTz();

            $table->index('alerte_id');

            $table->index(
                ['ambulance_id', 'statut'],
                'interventions_ambulance_status_index'
            );

            $table->index(
                ['ambulancier_user_id', 'statut'],
                'interventions_ambulancier_status_index'
            );

            $table->index(
                ['statut', 'affectee_at'],
                'interventions_status_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};