<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /** Clients inventés : noms fictifs, numéros à zéro, adresses e-mail example.com. */
    public function run(): void
    {
        $clients = [
            ['Boutique Exemple', 'boutique', 'Ville-Démo'],
            ['Atelier Fictif', 'atelier', 'Ville-Démo'],
            ['Cabinet Spécimen', 'cabinet', 'Ville-Démo'],
            ['École Modèle', 'ecole', 'Ville-Test'],
            ['Garage Imaginaire', 'garage', 'Ville-Test'],
        ];

        foreach ($clients as $i => [$nom, $identifiant, $ville]) {
            Client::create([
                'code_client' => sprintf('CLI-%04d', $i + 1),
                'nom' => $nom,
                'telephone' => sprintf('00 00 00 00 %02d', $i + 1),
                'email' => "{$identifiant}@example.com",
                'adresse' => sprintf('%d rue de la Démonstration', $i + 1),
                'ville' => $ville,
            ]);
        }
    }
}
