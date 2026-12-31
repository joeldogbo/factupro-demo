<?php

namespace Database\Seeders;

use App\Models\CategorieProduit;
use Illuminate\Database\Seeder;

class CategorieProduitSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code'        => 'CAT-001',
                'nom'         => 'Matériel informatique',
                'description' => 'Ordinateurs portables, PC de bureau, serveurs et workstations',
                'couleur'     => '#3B82F6',
            ],
            [
                'code'        => 'CAT-002',
                'nom'         => 'Périphériques',
                'description' => 'Écrans, claviers, souris, imprimantes, scanners et webcams',
                'couleur'     => '#8B5CF6',
            ],
            [
                'code'        => 'CAT-003',
                'nom'         => 'Réseaux & Câblage',
                'description' => 'Câbles réseau, switchs, routeurs, points d\'accès Wi-Fi et connecteurs',
                'couleur'     => '#10B981',
            ],
            [
                'code'        => 'CAT-004',
                'nom'         => 'Stockage & Accessoires',
                'description' => 'Clés USB, disques durs externes, cartes mémoire et hubs USB',
                'couleur'     => '#F59E0B',
            ],
            [
                'code'        => 'CAT-005',
                'nom'         => 'Alimentation & Protection',
                'description' => 'Onduleurs, multiprises parafoudre et régulateurs de tension',
                'couleur'     => '#EF4444',
            ],
            [
                'code'        => 'CAT-006',
                'nom'         => 'Consommables',
                'description' => 'Toners, cartouches d\'encre, rames de papier et rubans',
                'couleur'     => '#6B7280',
            ],
            [
                'code'        => 'CAT-007',
                'nom'         => 'Fournitures de bureau',
                'description' => 'Stylos, classeurs, cahiers, agrafeuses et matériels de bureau',
                'couleur'     => '#EC4899',
            ],
            [
                'code'        => 'CAT-008',
                'nom'         => 'Services & Prestations',
                'description' => 'Installation réseau, maintenance informatique, formation et assistance technique',
                'couleur'     => '#14B8A6',
            ],
        ];

        foreach ($categories as $categorie) {
            CategorieProduit::create($categorie);
        }
    }
}
