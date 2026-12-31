<?php

use App\Services\CalculFacture;

test('le total additionne les lignes puis ajoute la TVA', function () {
    $calcul = CalculFacture::calculer([
        ['quantite' => 2, 'prix_unitaire' => 1000],
        ['quantite' => 3, 'prix_unitaire' => 500],
    ], 0, 18);

    expect($calcul['montant_ht'])->toBe(3500.0)
        ->and($calcul['montant_tva'])->toBe(630.0)
        ->and($calcul['montant_ttc'])->toBe(4130.0)
        ->and(array_column($calcul['lignes'], 'montant_ligne'))->toBe([2000.0, 1500.0]);
});

test('la remise est déduite avant la TVA', function () {
    $calcul = CalculFacture::calculer([['quantite' => 2, 'prix_unitaire' => 1000]], 500, 18);

    // (2000 - 500) = 1500 ; TVA 18 % = 270 ; total 1770
    expect($calcul['montant_ht'])->toBe(2000.0)
        ->and($calcul['montant_tva'])->toBe(270.0)
        ->and($calcul['montant_ttc'])->toBe(1770.0);
});

test('sans TVA le total est égal au HT', function () {
    expect(CalculFacture::calculer([['quantite' => 1, 'prix_unitaire' => 1000]], 0, 0)['montant_ttc'])->toBe(1000.0);
});

test('les montants sont arrondis au centime', function () {
    $calcul = CalculFacture::calculer([['quantite' => 3, 'prix_unitaire' => 33.33]], 0, 18);

    expect($calcul['montant_ht'])->toBe(99.99)
        ->and($calcul['montant_tva'])->toBe(18.0)
        ->and($calcul['montant_ttc'])->toBe(117.99);
});

test('une remise négative ou supérieure au HT est refusée', function (float $remise) {
    CalculFacture::calculer([['quantite' => 1, 'prix_unitaire' => 1000]], $remise, 18);
})->with([-1.0, 1000.01])->throws(InvalidArgumentException::class);
