<?php

namespace Database\Seeders;

use App\Models\ParametreEntreprise;
use Illuminate\Database\Seeder;

class ParametreEntrepriseSeeder extends Seeder
{
    /** Entreprise inventée. */
    public function run(): void
    {
        ParametreEntreprise::create([
            'nom_entreprise' => 'FactuPro Démo',
            'slogan' => 'Application de démonstration',
            'adresse' => '1 rue de la Démonstration',
            'ville' => 'Ville-Démo',
            'pays' => 'Pays-Démo',
            'telephone' => '00 00 00 00 00',
            'email' => 'contact@example.com',
            'site_web' => 'www.example.com',
            'rccm' => 'RCCM-DEMO',
            'nif' => 'NIF-DEMO',
            'tva_defaut' => 18.00,
            'mentions_facture' => 'Document de démonstration, sans valeur commerciale.',
            'conditions_paiement' => 'Paiement à 30 jours net.',
        ]);
    }
}
