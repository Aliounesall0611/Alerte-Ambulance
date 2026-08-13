<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions_ambulances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ambulance_id')
                ->constrained('ambulances')
                ->restrictOnDelete();

            $table->foreignId('intervention_id')
                ->nullable()
                ->constrained('interventions')
                ->nullOnDelete();

            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);

            $table->decimal('precision_gps', 8, 2)
                ->nullable();

            $table->decimal('vitesse', 8, 2)
                ->nullable();

            $table->decimal('direction', 6, 2)
                ->nullable();

            $table->timestampTz('recorded_at')
                ->useCurrent();

            $table->index(
                ['ambulance_id', 'recorded_at'],
                'positions_ambulance_time_index'
            );

            $table->index(
                ['intervention_id', 'recorded_at'],
                'positions_intervention_time_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions_ambulances');
    }
};