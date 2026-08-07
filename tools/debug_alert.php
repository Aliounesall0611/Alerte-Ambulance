<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Alerte;

$a = Alerte::with(['ambulance.chauffeur','historique.utilisateur','etudiant.user'])->latest()->first();
if (!$a) {
    echo "NO_ALERT\n";
    exit;
}

echo "ID:" . $a->id . PHP_EOL;
echo "ambulance_id:" . ($a->ambulance_id ?? 'NULL') . PHP_EOL;
echo "statut:" . ($a->statut ?? 'NULL') . PHP_EOL;
echo "prise_en_charge_par:" . ($a->prise_en_charge_par ?? 'NULL') . PHP_EOL;
echo "prise_en_charge_at:" . ($a->prise_en_charge_at ? $a->prise_en_charge_at->toDateTimeString() : 'NULL') . PHP_EOL;
echo "depart_ambulance_at:" . ($a->depart_ambulance_at ? $a->depart_ambulance_at->toDateTimeString() : 'NULL') . PHP_EOL;
echo "arrivee_sur_place_at:" . ($a->arrivee_sur_place_at ? $a->arrivee_sur_place_at->toDateTimeString() : 'NULL') . PHP_EOL;
echo "terminee_at:" . ($a->terminee_at ? $a->terminee_at->toDateTimeString() : 'NULL') . PHP_EOL;
echo "ambulance exists:" . ($a->ambulance ? 'YES' : 'NO') . PHP_EOL;
if ($a->ambulance) {
    echo "amb imm:" . $a->ambulance->immatriculation . PHP_EOL;
    echo "amb chauffeur:" . ($a->ambulance->chauffeur ? $a->ambulance->chauffeur->name : 'NO') . PHP_EOL;
}

echo "historique count:" . ($a->historique->count() ?? 0) . PHP_EOL;
foreach ($a->historique as $h) {
    echo 'H:' . ($h->ancien_statut ?? 'NULL') . '->' . ($h->nouveau_statut ?? 'NULL') . ' by ' . ($h->utilisateur ? $h->utilisateur->name : 'UNK') . PHP_EOL;
}
