<?php

use App\Models\Facture;
use App\Models\Produit;

beforeEach(function () {
    $this->admin = utilisateur('admin');
    $this->actingAs($this->admin);
});

test('une facture est créée avec un total correct, recalculé par le serveur', function () {
    $a = Produit::factory()->create();
    $b = Produit::factory()->create();

    $this->post('/factures', donneesFacture([
        'produit_id' => [$a->id, $b->id],
        'quantite' => [2, 3],
        'prix_unitaire' => [1000, 500],
        'remise' => 500,
        'montant_ttc' => 1, // valeur envoyée par un client malveillant : ignorée
    ]))->assertSessionHasNoErrors()->assertRedirect();

    $facture = Facture::with('details')->sole();
    // 2x1000 + 3x500 = 3500 ; -500 = 3000 ; TVA 18 % = 540 ; total 3540
    expect($facture->montant_ht)->toBe('3500.00')
        ->and($facture->remise)->toBe('500.00')
        ->and($facture->montant_tva)->toBe('540.00')
        ->and($facture->montant_ttc)->toBe('3540.00')
        ->and($facture->statut)->toBe('brouillon')
        ->and($facture->details)->toHaveCount(2);
});

test('modifier une facture recalcule le total et remplace les lignes', function () {
    $facture = creerFacture();

    $this->put("/factures/{$facture->id}", donneesFacture([
        'quantite' => [5], 'conditions_paiement' => 'Comptant',
    ]))->assertSessionHasNoErrors();

    $facture->refresh();
    expect($facture->montant_ttc)->toBe('5900.00')
        ->and($facture->conditions_paiement)->toBe('Comptant')
        ->and($facture->details)->toHaveCount(1);
});

test('les données invalides sont refusées', function (array $donnees, string $champ) {
    $this->post('/factures', donneesFacture($donnees))->assertSessionHasErrors($champ);

    expect(Facture::count())->toBe(0);
})->with([
    'remise supérieure au HT' => [['remise' => 5000], 'remise'],
    'remise négative' => [['remise' => -1], 'remise'],
    'quantité nulle' => [['quantite' => [0]], 'quantite.0'],
    'prix négatif' => [['prix_unitaire' => [-1]], 'prix_unitaire.0'],
    'client inexistant' => [['client_id' => 9999], 'client_id'],
    'TVA supérieure à 100' => [['taux_tva' => 101], 'taux_tva'],
    'échéance avant la date' => [['date_echeance' => '2025-12-01'], 'date_echeance'],
    'description en tableau' => [['description' => [['x']]], 'description.0'],
    'indices décalés' => [['quantite' => [5 => 1]], 'quantite'],
    'lignes incomplètes' => [['quantite' => [1, 2]], 'produit_id'],
]);

test('créer une facture après une suppression ne provoque pas de numéro en double', function () {
    $premiere = creerFacture();
    $seconde = creerFacture();
    $this->delete("/factures/{$premiere->id}")->assertRedirect('/factures');

    $troisieme = creerFacture();

    expect($troisieme->numero_facture)->not->toBe($seconde->numero_facture)
        ->and($troisieme->numero_facture)->toBe('FAC-'.date('Y').'-0003');
});

test('la numérotation continue après 9999', function () {
    creerFacture()->update(['numero_facture' => 'FAC-'.date('Y').'-9999']);
    creerFacture()->update(['numero_facture' => 'FAC-'.date('Y').'-10000']);

    expect(creerFacture()->numero_facture)->toBe('FAC-'.date('Y').'-10001');
});

test('le PDF est généré', function () {
    $facture = creerFacture(['remise' => 500]);

    $reponse = $this->get("/factures/{$facture->id}/pdf")->assertOk();

    expect($reponse->headers->get('content-type'))->toBe('application/pdf')
        ->and($reponse->headers->get('content-disposition'))->toContain($facture->numero_facture.'.pdf')
        ->and($reponse->getContent())->toStartWith('%PDF-');

    // Un second PDF dans le même processus faisait planter l'application.
    $this->get("/factures/{$facture->id}/pdf")->assertOk();
});

test('la page et le PDF affichent la même remise en FCFA', function () {
    $facture = creerFacture(['remise' => 500])->load('client', 'details.produit', 'user');

    $page = view('factures.show', ['facture' => $facture, 'entreprise' => null, 'errors' => new Illuminate\Support\ViewErrorBag])->render();
    $pdf = view('factures.pdf', ['facture' => $facture, 'entreprise' => null])->render();

    foreach ([$page, $pdf] as $html) {
        expect($html)->toContain('500 FCFA')->toContain('1 770 FCFA')->not->toContain('500%');
    }
});

test('la duplication crée une nouvelle facture sans modifier l\'originale', function () {
    $originale = creerFacture(['remise' => 500, 'date_echeance' => '2026-01-20', 'notes' => 'Note']);
    $originale->update(['statut' => 'payée']);
    $avant = $originale->fresh('details')->toArray();

    $this->post("/factures/{$originale->id}/dupliquer")->assertRedirect();

    $copie = Facture::with('details')->latest('id')->first();
    expect(Facture::count())->toBe(2)
        ->and($originale->fresh('details')->toArray())->toBe($avant)
        ->and($copie->id)->not->toBe($originale->id)
        ->and($copie->numero_facture)->not->toBe($originale->numero_facture)
        ->and($copie->statut)->toBe('brouillon')
        ->and($copie->montant_ttc)->toBe($originale->montant_ttc)
        ->and($copie->notes)->toBe('Note')
        ->and($copie->date_facture->toDateString())->toBe(today()->toDateString())
        ->and($copie->date_echeance->toDateString())->toBe(today()->addDays(10)->toDateString())
        ->and($copie->details)->toHaveCount(1)
        ->and($copie->details[0]->id)->not->toBe($avant['details'][0]['id']);
});

test('la duplication n\'est pas possible par un simple lien', function () {
    $facture = creerFacture();

    $this->get("/factures/{$facture->id}/dupliquer")->assertStatus(405);

    expect(Facture::count())->toBe(1);
});

test('une facture payée ne peut ni changer de statut, ni être modifiée, ni être supprimée', function () {
    $facture = creerFacture();
    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'payée'])->assertSessionHasNoErrors();

    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'brouillon'])->assertSessionHasErrors('statut');
    $this->put("/factures/{$facture->id}", donneesFacture())->assertForbidden();
    $this->delete("/factures/{$facture->id}")->assertForbidden();

    expect($facture->fresh()->statut)->toBe('payée');
});

test('le stock suit le statut de la facture', function () {
    $produit = Produit::factory()->create(['stock' => 10]);
    $facture = creerFacture(['produit_id' => [$produit->id], 'quantite' => [4]]);

    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'envoyée']);
    expect($produit->fresh()->stock)->toBe(6);

    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'annulée']);
    expect($produit->fresh()->stock)->toBe(10);
});

test('un stock insuffisant bloque l\'envoi, même réparti sur deux lignes', function () {
    $produit = Produit::factory()->create(['stock' => 5]);
    $facture = creerFacture([
        'produit_id' => [$produit->id, $produit->id], 'quantite' => [3, 3], 'prix_unitaire' => [1000, 1000],
    ]);

    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'envoyée'])->assertSessionHasErrors('statut');

    expect($produit->fresh()->stock)->toBe(5)->and($facture->fresh()->statut)->toBe('brouillon');
});

test('une prestation sans stock peut être facturée', function () {
    $service = Produit::factory()->create(['unite' => 'heure', 'stock' => 0]);
    $facture = creerFacture(['produit_id' => [$service->id]]);

    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'envoyée'])->assertSessionHasNoErrors();

    expect($facture->fresh()->statut)->toBe('envoyée')->and($service->fresh()->stock)->toBe(0);
});
