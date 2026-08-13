<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 150);

            $table->string(
                'entity_type',
                150
            );

            $table->unsignedBigInteger(
                'entity_id'
            )->nullable();

            $table->jsonb('old_values')
                ->nullable();

            $table->jsonb('new_values')
                ->nullable();

            $table->ipAddress('ip_address')
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            $table->timestampTz('created_at')
                ->useCurrent();

            $table->index(
                ['entity_type', 'entity_id'],
                'audit_entity_index'
            );

            $table->index(
                ['user_id', 'created_at'],
                'audit_user_date_index'
            );
        });

        /*
         * Migration des anciennes données logs_systeme.
         */
        if (Schema::hasTable('logs_systeme')) {
            DB::table('logs_systeme')
                ->orderBy('id')
                ->chunkById(200, function ($logs) {
                    foreach ($logs as $log) {
                        $details = null;

                        if (!empty($log->details)) {
                            $decoded = json_decode(
                                $log->details,
                                true
                            );

                            $details =
                                json_last_error() === JSON_ERROR_NONE
                                    ? $decoded
                                    : [
                                        'details' => $log->details
                                    ];
                        }

                        $entityId =
                            $details['id']
                            ?? $details['entity_id']
                            ?? $details['alerte_id']
                            ?? $details['ambulance_id']
                            ?? $details['user_id']
                            ?? null;

                        DB::table('audit_logs')->insert([
                            'user_id' =>
                                $log->user_id,

                            'action' =>
                                $log->action,

                            'entity_type' =>
                                $log->module
                                ?? 'systeme',

                            'entity_id' =>
                                $entityId,

                            'old_values' =>
                                null,

                            'new_values' =>
                                $details !== null
                                    ? json_encode($details)
                                    : null,

                            'ip_address' =>
                                $log->ip_address,

                            'user_agent' =>
                                $log->user_agent,

                            'created_at' =>
                                $log->created_at
                                ?? now(),
                        ]);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};