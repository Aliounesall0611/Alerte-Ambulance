<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('ambulance_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('prise_en_charge_par')->nullable()->constrained('users')->onDelete('set null');

            // Localisation
            $table->string('localisation');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Description
            $table->text('description_etat');
            $table->text('premiers_soins')->nullable();
            $table->string('niveau_urgence', 20)->default('normale')
                  ->comment('normale, elevee, critique');

            // Statut
            $table->enum('statut', ['envoyee', 'recue', 'en_route', 'arrivee', 'terminee', 'annulee'])
                  ->default('envoyee');

            // Timestamps
            $table->timestamp('date_heure')->useCurrent();
            $table->timestamp('prise_en_charge_at')->nullable();
            $table->timestamp('depart_ambulance_at')->nullable();
            $table->timestamp('arrivee_sur_place_at')->nullable();
            $table->timestamp('terminee_at')->nullable();

            // Informations complémentaires
            $table->string('telephone_contact')->nullable();
            $table->string('point_rdv')->nullable();
            $table->text('notes')->nullable();
            $table->float('duree_trajet')->nullable(); // en minutes

            $table->timestamps();

            // Index pour les performances
            $table->index(['statut', 'date_heure']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('alertes');
    }
};
