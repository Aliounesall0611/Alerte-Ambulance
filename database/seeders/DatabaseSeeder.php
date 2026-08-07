<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Ambulance;
use App\Models\Alerte;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Créer l'administrateur système
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role' => 'administrateur',
            'is_active' => true
        ]);

        $this->command->info('✅ Base de données initialisée avec succès ! Admin: admin@gmail.com / admin123 | Ambulancier: ambulancier@gmail.com / ambulancier123 | Étudiant: etudiant@gmail.com / etudiant123');
    }
}
