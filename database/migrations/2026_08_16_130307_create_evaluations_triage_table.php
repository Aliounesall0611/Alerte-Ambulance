<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'evaluations_triage',
            function (Blueprint $table) {
                $table->id();

                /*
                |--------------------------------------------------------------------------
                | ALERTE
                |--------------------------------------------------------------------------
                */

                $table
                    ->foreignId('alerte_id')
                    ->constrained('alertes')
                    ->cascadeOnDelete();

                /*
                |--------------------------------------------------------------------------
                | TYPE D'ÉVALUATION
                |--------------------------------------------------------------------------
                |
                | automatique :
                | pré-triage effectué à la création.
                |
                | humaine :
                | future réévaluation par un utilisateur autorisé.
                |
                */

                $table
                    ->string(
                        'type_evaluation',
                        20
                    )
                    ->default('automatique');

                /*
                 * Utilisateur à l'origine des informations.
                 *
                 * Pour le pré-triage automatique, il s'agit
                 * du demandeur qui a rempli le formulaire.
                 *
                 * Pour une future réévaluation humaine,
                 * il s'agira de l'évaluateur.
                 */
                $table
                    ->foreignId('evalue_par_user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                /*
                |--------------------------------------------------------------------------
                | OBSERVATIONS STRUCTURÉES
                |--------------------------------------------------------------------------
                */

                $table
                    ->string(
                        'conscience',
                        30
                    );

                $table
                    ->string(
                        'respiration',
                        40
                    );

                $table
                    ->boolean(
                        'saignement_abondant'
                    )
                    ->default(false);

                $table
                    ->boolean(
                        'douleur_intense'
                    )
                    ->default(false);

                $table
                    ->boolean(
                        'traumatisme_majeur'
                    )
                    ->default(false);

                /*
                |--------------------------------------------------------------------------
                | RÉSULTAT
                |--------------------------------------------------------------------------
                */

                $table
                    ->string(
                        'niveau_calcule',
                        20
                    );

                /*
                 * Permet de savoir quelles règles ont produit
                 * historiquement le résultat.
                 */
                $table
                    ->string(
                        'version_algorithme',
                        20
                    )
                    ->default('v1');

                /*
                 * Prévu pour les futures évaluations humaines.
                 */
                $table
                    ->text(
                        'commentaire'
                    )
                    ->nullable();

                $table->timestamps();

                /*
                |--------------------------------------------------------------------------
                | INDEX
                |--------------------------------------------------------------------------
                */

                $table->index([
                    'alerte_id',
                    'created_at',
                ]);

                $table->index([
                    'type_evaluation',
                    'niveau_calcule',
                ]);

                $table->index(
                    'evalue_par_user_id'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'evaluations_triage'
        );
    }
};