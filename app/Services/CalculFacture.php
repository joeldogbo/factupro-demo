<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Unique endroit où les montants d'une facture sont calculés.
 *
 * montant_ht  = somme des lignes, avant remise
 * montant_tva = (montant_ht - remise) x taux
 * montant_ttc = montant_ht - remise + montant_tva
 */
final class CalculFacture
{
    /**
     * @param  array<int, array{quantite: int|float|string, prix_unitaire: int|float|string}>  $lignes
     * @return array{montant_ht: float, montant_tva: float, montant_ttc: float, lignes: array<int, array<string, mixed>>}
     */
    public static function calculer(array $lignes, float $remise, float $tauxTva): array
    {
        $montantHt = 0.0;

        foreach ($lignes as $i => $ligne) {
            $montantLigne = round((float) $ligne['quantite'] * (float) $ligne['prix_unitaire'], 2);
            $lignes[$i]['montant_ligne'] = $montantLigne;
            $montantHt += $montantLigne;
        }

        $montantHt = round($montantHt, 2);

        if ($remise < 0 || $remise > $montantHt) {
            throw new InvalidArgumentException('La remise doit être comprise entre 0 et le total HT.');
        }

        $netHt = round($montantHt - $remise, 2);
        $montantTva = round($netHt * $tauxTva / 100, 2);

        return [
            'montant_ht' => $montantHt,
            'montant_tva' => $montantTva,
            'montant_ttc' => round($netHt + $montantTva, 2),
            'lignes' => $lignes,
        ];
    }
}
