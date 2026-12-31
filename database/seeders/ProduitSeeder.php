<?php

namespace Database\Seeders;

use App\Models\CategorieProduit;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn(string $code) => CategorieProduit::where('code', $code)->value('id');

        $produits = [
            // Matériel informatique
            ['code_produit' => 'PRD-0001', 'categorie_id' => $cat('CAT-001'), 'designation' => 'Ordinateur portable 15 pouces',         'description' => 'Écran 15 pouces, 8 Go RAM, 256 Go SSD',           'prix_unitaire' => 350000, 'unite' => 'pièce',   'stock' => 20],
            ['code_produit' => 'PRD-0011', 'categorie_id' => $cat('CAT-001'), 'designation' => 'Ordinateur portable 14 pouces', 'description' => 'Écran 14 pouces, 16 Go RAM, 512 Go SSD',          'prix_unitaire' => 480000, 'unite' => 'pièce',   'stock' => 12],
            ['code_produit' => 'PRD-0012', 'categorie_id' => $cat('CAT-001'), 'designation' => 'PC de bureau',   'description' => 'Tour, 8 Go RAM, 1 To HDD',       'prix_unitaire' => 280000, 'unite' => 'pièce',   'stock' => 8],

            // Périphériques
            ['code_produit' => 'PRD-0002', 'categorie_id' => $cat('CAT-002'), 'designation' => 'Imprimante laser',        'description' => 'Imprimante laser monochrome A4',                           'prix_unitaire' => 185000, 'unite' => 'pièce',   'stock' => 15],
            ['code_produit' => 'PRD-0003', 'categorie_id' => $cat('CAT-002'), 'designation' => 'Écran 24 pouces',           'description' => 'Moniteur LED Full HD 24 pouces',                           'prix_unitaire' => 120000, 'unite' => 'pièce',   'stock' => 30],
            ['code_produit' => 'PRD-0004', 'categorie_id' => $cat('CAT-002'), 'designation' => 'Clavier + Souris sans fil','description' => 'Kit clavier et souris sans fil',                           'prix_unitaire' => 25000,  'unite' => 'kit',     'stock' => 50],
            ['code_produit' => 'PRD-0013', 'categorie_id' => $cat('CAT-002'), 'designation' => 'Webcam HD',           'description' => 'Caméra Full HD 1080p avec micro intégré',                  'prix_unitaire' => 45000,  'unite' => 'pièce',   'stock' => 20],

            // Réseaux & Câblage
            ['code_produit' => 'PRD-0005', 'categorie_id' => $cat('CAT-003'), 'designation' => 'Câble réseau RJ45 Cat6 (3m)',       'description' => 'Câble réseau Ethernet catégorie 6, 3 mètres',              'prix_unitaire' => 3500,   'unite' => 'pièce',   'stock' => 200],
            ['code_produit' => 'PRD-0014', 'categorie_id' => $cat('CAT-003'), 'designation' => 'Switch réseau 8 ports',     'description' => 'Switch Gigabit non manageable 8 ports RJ45',               'prix_unitaire' => 35000,  'unite' => 'pièce',   'stock' => 18],
            ['code_produit' => 'PRD-0015', 'categorie_id' => $cat('CAT-003'), 'designation' => 'Routeur Wi-Fi',   'description' => 'Routeur dual-band AC1200, 4 antennes',                     'prix_unitaire' => 55000,  'unite' => 'pièce',   'stock' => 14],

            // Stockage & Accessoires
            ['code_produit' => 'PRD-0006', 'categorie_id' => $cat('CAT-004'), 'designation' => 'Clé USB 32 Go',            'description' => 'Clé USB 3.0',                        'prix_unitaire' => 8000,   'unite' => 'pièce',   'stock' => 100],
            ['code_produit' => 'PRD-0016', 'categorie_id' => $cat('CAT-004'), 'designation' => 'Disque dur externe 1 To',   'description' => 'Disque dur portable USB 3.0, 1 To',                        'prix_unitaire' => 55000,  'unite' => 'pièce',   'stock' => 35],
            ['code_produit' => 'PRD-0017', 'categorie_id' => $cat('CAT-004'), 'designation' => 'Hub USB 4 ports',                   'description' => 'Concentrateur USB 3.0 4 ports avec alimentation',           'prix_unitaire' => 12000,  'unite' => 'pièce',   'stock' => 60],

            // Alimentation & Protection
            ['code_produit' => 'PRD-0007', 'categorie_id' => $cat('CAT-005'), 'designation' => 'Onduleur 650VA',                'description' => 'Onduleur de protection 650VA',                 'prix_unitaire' => 75000,  'unite' => 'pièce',   'stock' => 25],
            ['code_produit' => 'PRD-0018', 'categorie_id' => $cat('CAT-005'), 'designation' => 'Onduleur 1000VA',               'description' => 'Onduleur 1000VA avec LCD',                    'prix_unitaire' => 120000, 'unite' => 'pièce',   'stock' => 10],
            ['code_produit' => 'PRD-0019', 'categorie_id' => $cat('CAT-005'), 'designation' => 'Multiprise parafoudre 6 prises',    'description' => 'Multiprise avec protection parafoudre, câble 3m',          'prix_unitaire' => 15000,  'unite' => 'pièce',   'stock' => 45],

            // Consommables
            ['code_produit' => 'PRD-0008', 'categorie_id' => $cat('CAT-006'), 'designation' => 'Toner noir',                      'description' => 'Cartouche toner noire pour imprimante laser',                    'prix_unitaire' => 35000,  'unite' => 'pièce',   'stock' => 40],
            ['code_produit' => 'PRD-0009', 'categorie_id' => $cat('CAT-006'), 'designation' => 'Rame de papier A4 (500 feuilles)',   'description' => 'Papier blanc A4 80 g/m², 500 feuilles',                   'prix_unitaire' => 3500,   'unite' => 'rame',    'stock' => 500],
            ['code_produit' => 'PRD-0020', 'categorie_id' => $cat('CAT-006'), 'designation' => 'Cartouche encre noire',      'description' => 'Cartouche encre noire',                    'prix_unitaire' => 12000,  'unite' => 'pièce',   'stock' => 60],

            // Fournitures de bureau
            ['code_produit' => 'PRD-0021', 'categorie_id' => $cat('CAT-007'), 'designation' => 'Lot de 10 stylos bille',        'description' => 'Stylos bille bleus, pointe moyenne',                      'prix_unitaire' => 2500,   'unite' => 'lot',     'stock' => 150],
            ['code_produit' => 'PRD-0022', 'categorie_id' => $cat('CAT-007'), 'designation' => 'Classeur à levier A4 (lot 5)',      'description' => 'Classeurs rigides A4, dos 8 cm, coloris assortis',         'prix_unitaire' => 7500,   'unite' => 'lot',     'stock' => 80],

            // Services & Prestations
            ['code_produit' => 'PRD-0010', 'categorie_id' => $cat('CAT-008'), 'designation' => 'Installation réseau (prestation)',  'description' => 'Service d\'installation réseau LAN/WLAN',                  'prix_unitaire' => 150000, 'unite' => 'forfait', 'stock' => 0],
            ['code_produit' => 'PRD-0023', 'categorie_id' => $cat('CAT-008'), 'designation' => 'Maintenance informatique (h/h)',    'description' => 'Intervention sur site, tarif horaire',                     'prix_unitaire' => 15000,  'unite' => 'heure',   'stock' => 0],
            ['code_produit' => 'PRD-0024', 'categorie_id' => $cat('CAT-008'), 'designation' => 'Formation bureautique (demi-jour)', 'description' => 'Formation bureautique — groupe de 5 max',      'prix_unitaire' => 75000,  'unite' => 'session', 'stock' => 0],
        ];

        foreach ($produits as $produit) {
            Produit::create($produit);
        }
    }
}
