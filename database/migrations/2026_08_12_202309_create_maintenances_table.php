<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ambulance_id')
                ->constrained('ambulances')
                ->restrictOnDelete();

            $table->string(
                'type_maintenance',
                100
            );

            $table->text('description')
                ->nullable();

            $table->unsignedInteger('kilometrage')
                ->nullable();

            $table->timestampTz('date_debut');

            $table->timestampTz('date_fin')
                ->nullable();

            $table->date('prochaine_echeance')
                ->nullable();

            $table->decimal('cout', 12, 2)
                ->nullable();

            $table->string('statut', 30)
                ->default('planifiee');

            $table->timestampsTz();

            $table->index(
                ['ambulance_id', 'statut'],
                'maintenances_ambulance_statut_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};