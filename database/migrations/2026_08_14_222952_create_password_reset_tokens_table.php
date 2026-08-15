<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration.
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'password_reset_tokens'
            )
        ) {
            return;
        }

        Schema::create(
            'password_reset_tokens',
            function (Blueprint $table) {

                /*
                 * L'adresse e-mail sert d'identifiant
                 * pour le jeton de récupération.
                 */
                $table
                    ->string('email')
                    ->primary();

                /*
                 * Laravel stocke ici le hash
                 * du jeton de récupération.
                 */
                $table
                    ->string('token');

                /*
                 * Permet au PasswordBroker
                 * de vérifier l'expiration
                 * et le throttle.
                 */
                $table
                    ->timestamp('created_at')
                    ->nullable();
            }
        );
    }


    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'password_reset_tokens'
        );
    }
};