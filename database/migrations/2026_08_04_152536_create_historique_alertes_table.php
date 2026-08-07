<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historique_alertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alerte_id')->constrained()->onDelete('cascade');
            $table->enum('ancien_statut', ['envoyee', 'recue', 'en_route', 'arrivee', 'terminee', 'annulee']);
            $table->enum('nouveau_statut', ['envoyee', 'recue', 'en_route', 'arrivee', 'terminee', 'annulee']);
            $table->foreignId('modifie_par')->constrained('users');
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->index(['alerte_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('historique_alertes');
    }
};
