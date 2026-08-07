<?php

namespace App\Console\Commands;

use App\Models\Ambulance;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class AmbulanceMaintenanceCheck extends Command
{
    protected $signature = 'ambulance:maintenance-check';
    protected $description = 'Vérifie les ambulances nécessitant une maintenance';

    public function handle()
    {
        $ambulances = Ambulance::maintenanceRequise()->get();

        foreach ($ambulances as $ambulance) {
            $this->info("Ambulance {$ambulance->immatriculation} nécessite une maintenance");

            // Notification aux administrateurs
            // Mail::to(config('mail.admin_email'))->send(new MaintenanceAlert($ambulance));
        }

        $this->info("Vérification terminée. {$ambulances->count()} ambulances nécessitent une maintenance.");
    }
}
