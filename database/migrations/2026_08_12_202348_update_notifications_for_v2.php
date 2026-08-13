<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->foreignId('intervention_id')
                ->nullable()
                ->constrained('interventions')
                ->nullOnDelete();

            $table->string('canal', 20)
                ->default('in_app');

            $table->jsonb('data')
                ->nullable();

            $table->string('statut_envoi', 20)
                ->default('en_attente');

            $table->timestampTz('sent_at')
                ->nullable();

            $table->timestampTz('failed_at')
                ->nullable();

            $table->index(
                [
                    'user_id',
                    'read_at',
                    'created_at'
                ],
                'notifications_user_read_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(
                'notifications_user_read_date_index'
            );

            $table->dropConstrainedForeignId(
                'intervention_id'
            );

            $table->dropColumn([
                'canal',
                'data',
                'statut_envoi',
                'sent_at',
                'failed_at',
            ]);
        });
    }
};