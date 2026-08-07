<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ambulances', function (Blueprint $table) {
            $table->id();
            $table->string('immatriculation')->unique();
            $table->string('marque');
            $table->string('modele');
            $table->enum('statut', ['disponible', 'en_service', 'hors_service', 'en_maintenance'])
                  ->default('disponible');
            $table->foreignId('chauffeur_id')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('annee_fabrication')->nullable();
            $table->integer('kilometrage')->default(0);
            $table->integer('capacite')->default(6); // Nombre de places
            $table->json('equipements')->nullable(); // Liste du matériel médical
            $table->date('derniere_maintenance')->nullable();
            $table->date('prochaine_maintenance')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();

            $table->index(['statut', 'chauffeur_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ambulances');
    }
};
