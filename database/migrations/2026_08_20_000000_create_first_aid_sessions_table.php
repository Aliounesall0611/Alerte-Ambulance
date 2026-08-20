<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('first_aid_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('alerte_id')->nullable()->constrained('alertes')->nullOnDelete();
            $table->string('protocol_key', 80)->nullable();
            $table->string('current_node', 80)->default('safety_gate');
            $table->boolean('is_critical')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['alerte_id', 'created_at']);
        });

        Schema::create('first_aid_session_events', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('first_aid_session_id')
                ->constrained('first_aid_sessions')
                ->cascadeOnDelete();
            $table->string('actor', 20);
            $table->string('event_type', 50);
            $table->json('payload');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['first_aid_session_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('first_aid_session_events');
        Schema::dropIfExists('first_aid_sessions');
    }
};
