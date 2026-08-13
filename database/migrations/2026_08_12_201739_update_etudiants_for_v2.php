<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('etudiants', function (Blueprint $table) {
            $table->string('groupe_sanguin', 10)
                ->nullable();

            $table->jsonb('allergies')
                ->nullable();

            // Un utilisateur ne doit avoir qu'un seul profil étudiant.
            // IMPORTANT : vérifier d'abord qu'il n'existe aucun doublon user_id.
            $table->unique(
                'user_id',
                'etudiants_user_id_unique'
            );

            $table->index(
                'classe',
                'etudiants_classe_index'
            );

            $table->index(
                'filiere',
                'etudiants_filiere_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('etudiants', function (Blueprint $table) {
            $table->dropUnique(
                'etudiants_user_id_unique'
            );

            $table->dropIndex(
                'etudiants_classe_index'
            );

            $table->dropIndex(
                'etudiants_filiere_index'
            );

            $table->dropColumn([
                'groupe_sanguin',
                'allergies',
            ]);
        });
    }
};