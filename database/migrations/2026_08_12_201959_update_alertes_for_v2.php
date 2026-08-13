<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            $table->string('reference', 30)
                ->nullable()
                ->unique();

            $table->foreignId('demandeur_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('victime_etudiant_id')
                ->nullable()
                ->constrained('etudiants')
                ->nullOnDelete();

            $table->string('victime_type', 30)
                ->nullable();

            $table->string('victime_nom', 150)
                ->nullable();

            $table->string('victime_prenom', 150)
                ->nullable();

            $table->string('type_urgence', 50)
                ->default('autre');

            $table->string('niveau_signale', 20)
                ->nullable();

            $table->string('niveau_evalue', 20)
                ->nullable();

            $table->decimal('precision_gps', 8, 2)
                ->nullable();

            $table->timestampTz('validee_at')
                ->nullable();

            $table->timestampTz('affectee_at')
                ->nullable();

            $table->timestampTz('annulee_at')
                ->nullable();

            $table->timestampTz('cloturee_at')
                ->nullable();

            $table->index(
                ['niveau_signale', 'statut'],
                'alertes_niveau_statut_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            $table->dropIndex(
                'alertes_niveau_statut_index'
            );

            $table->dropConstrainedForeignId(
                'demandeur_user_id'
            );

            $table->dropConstrainedForeignId(
                'victime_etudiant_id'
            );

            $table->dropColumn([
                'reference',
                'victime_type',
                'victime_nom',
                'victime_prenom',
                'type_urgence',
                'niveau_signale',
                'niveau_evalue',
                'precision_gps',
                'validee_at',
                'affectee_at',
                'annulee_at',
                'cloturee_at',
            ]);
        });
    }
};