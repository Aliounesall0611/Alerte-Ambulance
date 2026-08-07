<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use App\Models\User;

$etudiant = Etudiant::first();
if(!$etudiant){ echo "NO_ETUDIANT\n"; exit; }

$ambulance = Ambulance::disponible()->whereNotNull('chauffeur_id')->first();
if(!$ambulance){ echo "NO_AVAILABLE_AMBULANCE\n"; exit; }

$chauffeur = $ambulance->chauffeur;
if(!$chauffeur){ echo "NO_CHAUFFEUR\n"; exit; }

$alerte = Alerte::create([
    'etudiant_id' => $etudiant->id,
    'description_etat' => 'Test création alerte affectée',
    'localisation' => 'Test Localisation',
    'latitude' => 14.7,
    'longitude' => -17.45,
    'niveau_urgence' => 'normale',
    'telephone_contact' => '000',
    'point_rdv' => 'Entrée test',
    'premiers_soins' => 'Aucun',
    'statut' => 'envoyee',
    'date_heure' => now(),
]);

// Affecter immédiatement
$alerte->accepterAlerte($ambulance, $chauffeur);
$alerte->logChangementStatut('envoyee', $chauffeur);

echo "CREATED_ALERT_ID:" . $alerte->id . PHP_EOL;
echo "ambulance_id:" . ($alerte->ambulance_id ?? 'NULL') . PHP_EOL;
echo "prise_en_charge_par:" . ($alerte->prise_en_charge_par ?? 'NULL') . PHP_EOL;
