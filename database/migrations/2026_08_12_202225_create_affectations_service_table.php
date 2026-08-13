<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations_service', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ambulance_id')
                ->constrained('ambulances')
                ->restrictOnDelete();

            $table->foreignId('ambulancier_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestampTz('debut_service');

            $table->timestampTz('fin_service')
                ->nullable();

            $table->string('statut', 20)
                ->default('planifie');

            $table->timestampsTz();

            $table->index(
                [
                    'ambulance_id',
                    'ambulancier_user_id',
                    'statut'
                ],
                'affectations_service_dispatch_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations_service');
    }
};