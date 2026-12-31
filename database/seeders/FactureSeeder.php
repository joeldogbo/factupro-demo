<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Facture;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\User;
use App\Services\CalculFacture;
use Illuminate\Database\Seeder;

class FactureSeeder extends Seeder
{
    /** Factures inventées : numéro, type, client, auteur, date, échéance, statut, remise (FCFA), lignes [produit => quantité], paiement [montant, mode]. */
    private const FACTURES = [
        ['FAC-2025-0001', 'vente', 1, 'admin', '2025-01-15', '2025-02-15', 'payée', 50000, [1 => 2, 4 => 2, 3 => 2], ['total', 'virement']],
        ['FAC-2025-0002', 'vente', 2, 'gestionnaire', '2025-02-03', '2025-03-03', 'envoyée', 0, [2 => 1, 8 => 3, 9 => 5], [100000, 'orange_money']],
        ['PRO-2025-0001', 'proforma', 3, 'gestionnaire', '2025-02-20', '2025-03-22', 'brouillon', 0, [1 => 5, 3 => 5, 7 => 5], null],
        ['FAC-2025-0003', 'vente', 4, 'admin', '2025-03-05', '2025-03-05', 'payée', 0, [10 => 1, 14 => 2, 5 => 10], ['total', 'espèces']],
        ['FAC-2025-0004', 'vente', 5, 'gestionnaire', '2025-03-18', '2025-04-18', 'envoyée', 0, [6 => 10, 9 => 20], null],
        ['FAC-2025-0005', 'vente', 1, 'admin', '2025-04-01', '2025-05-01', 'annulée', 0, [1 => 1], null],
        ['BL-2025-0001', 'bordereau', 2, 'admin', '2025-04-10', '2025-05-10', 'payée', 0, [4 => 5, 6 => 5], ['total', 'wave']],
    ];

    public function run(): void
    {
        $produits = Produit::all()->keyBy('code_produit');
        $clients = Client::pluck('id', 'code_client');
        $auteurs = User::pluck('id', 'email');

        foreach (self::FACTURES as [$numero, $type, $client, $auteur, $date, $echeance, $statut, $remise, $lignes, $paiement]) {
            $calcul = CalculFacture::calculer(collect($lignes)->map(function ($quantite, $code) use ($produits) {
                $produit = $produits[sprintf('PRD-%04d', $code)];

                return [
                    'produit_id' => $produit->id,
                    'designation' => $produit->designation,
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit->prix_unitaire,
                ];
            })->values()->all(), $remise, 18);

            $facture = Facture::create([
                'numero_facture' => $numero,
                'type' => $type,
                'client_id' => $clients[sprintf('CLI-%04d', $client)],
                'user_id' => $auteurs["{$auteur}@example.com"],
                'date_facture' => $date,
                'date_echeance' => $echeance,
                'statut' => $statut,
                'remise' => $remise,
                'tva' => 18,
                'montant_ht' => $calcul['montant_ht'],
                'montant_tva' => $calcul['montant_tva'],
                'montant_ttc' => $calcul['montant_ttc'],
            ]);
            $facture->details()->createMany($calcul['lignes']);

            if ($paiement) {
                Paiement::create([
                    'facture_id' => $facture->id,
                    'montant' => $paiement[0] === 'total' ? $facture->montant_ttc : $paiement[0],
                    'mode_paiement' => $paiement[1],
                    'date_paiement' => $date,
                ]);
            }
        }
    }
}
