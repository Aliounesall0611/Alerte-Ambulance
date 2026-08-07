<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->string('code_permanent', 20)->unique();
            $table->string('telephone', 20)->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('classe')->nullable();
            $table->string('filiere')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->text('adresse')->nullable();
            $table->string('contact_urgence')->nullable();
            $table->json('antecedents_medicaux')->nullable();
            $table->timestamps();

            // Index pour les recherches
            $table->index(['nom', 'prenom', 'code_permanent']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('etudiants');
    }
};
