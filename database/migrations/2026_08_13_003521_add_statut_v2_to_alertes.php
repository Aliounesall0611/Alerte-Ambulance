<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            $table->string('statut_v2', 40)
                ->nullable()
                ->after('statut');

            $table->index(
                ['statut_v2', 'date_heure'],
                'alertes_statut_v2_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            $table->dropIndex(
                'alertes_statut_v2_date_index'
            );

            $table->dropColumn('statut_v2');
        });
    }
};