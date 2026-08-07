<?php

namespace App\Console\Commands;

use App\Models\Alerte;
use Illuminate\Console\Command;

class CleanOldAlertes extends Command
{
    protected $signature = 'alertes:clean {--days=30}';
    protected $description = 'Supprime les anciennes alertes terminées ou annulées';

    public function handle()
    {
        $days = $this->option('days');
        $date = now()->subDays($days);

        $alertes = Alerte::whereIn('statut', ['terminee', 'annulee'])
                        ->where('created_at', '<', $date)
                        ->delete();

        $this->info("{$alertes} alertes supprimées.");
    }
}
