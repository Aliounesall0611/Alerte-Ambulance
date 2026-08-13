<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ambulance_equipement', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ambulance_id')
                ->constrained('ambulances')
                ->cascadeOnDelete();

            $table->foreignId('equipement_id')
                ->constrained('equipements')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantite')
                ->default(1);

            $table->string('etat', 30)
                ->default('operationnel');

            $table->unique(
                ['ambulance_id', 'equipement_id'],
                'ambulance_equipement_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ambulance_equipement');
    }
};