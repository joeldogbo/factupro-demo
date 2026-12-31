<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Comptes de démonstration (mot de passe : « password »). À ne pas utiliser en production.
        foreach (['admin' => 'Admin Démo', 'gestionnaire' => 'Gestionnaire Démo', 'lecteur' => 'Lecteur Démo'] as $role => $nom) {
            User::factory()->create([
                'name' => $nom,
                'email' => "{$role}@example.com",
                'role' => $role,
            ]);
        }

        $this->call([
            RolesPermissionsSeeder::class,    // rôles et permissions, en premier
            ParametreEntrepriseSeeder::class,
            CategorieProduitSeeder::class,    // avant les produits
            ClientSeeder::class,
            ProduitSeeder::class,
            FactureSeeder::class,
        ]);
    }
}
