<?php

use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

test('toutes les pages s\'affichent avec les données de démonstration', function () {
    $this->seed(DatabaseSeeder::class);
    $this->actingAs(User::where('email', 'admin@example.com')->sole());
    $brouillon = Facture::where('statut', 'brouillon')->sole();
    $produit = Produit::has('detailsFacture')->first();
    $this->post("/factures/{$brouillon->id}/dupliquer"); // crée aussi une notification et une ligne d'historique

    foreach ([
        '/dashboard', '/profile', '/notifications', '/historique', '/manuel', '/manuel/download',
        '/factures', '/factures?search=Exemple&statut=payée&sort=montant_ttc&dir=asc&per_page=all', '/factures/create',
        "/factures/{$brouillon->id}", "/factures/{$brouillon->id}/edit",
        '/clients', '/clients?ville=Ville-Test', '/clients/create', '/clients/'.Client::first()->id, '/clients/'.Client::first()->id.'/edit',
        '/produits', '/produits?stock_filter=rupture', '/produits/create', "/produits/{$produit->id}", "/produits/{$produit->id}/edit",
        '/users', '/users/create', '/users/'.User::first()->id.'/edit',
        '/roles', '/roles/create', '/roles/'.Role::first()->id.'/edit',
    ] as $url) {
        expect($this->get($url)->status())->toBe(200, $url);
    }

    $this->get('/dashboard')->assertSee('Nouvelle facture '.Facture::latest('id')->first()->numero_facture);
});

test('les filtres invalides ne provoquent pas d\'erreur serveur', function (string $url) {
    $this->actingAs(utilisateur('admin'))->get($url)->assertStatus(302)->assertSessionHasErrors();
})->with([
    '/factures?search[]=x', '/factures?date_debut=nimporte', '/clients?ville[]=x', '/produits?stock_filter=x', '/historique?date_fin=x',
]);

test('la liste des factures ne fait pas une requête par facture', function () {
    $this->actingAs(utilisateur('admin'));
    $compter = function () {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/factures')->assertOk();

        return count(DB::getQueryLog());
    };
    creerFacture();
    creerFacture();
    $compter(); // premier appel : remplit le cache des permissions
    $deux = $compter();

    foreach (range(1, 8) as $_) {
        creerFacture();
    }

    // Les notifications affichées sont chargées en une seule requête, quel que soit leur nombre.
    expect($compter())->toBe($deux);
});

test('un client et un produit se créent avec des données valides uniquement', function () {
    $this->actingAs(utilisateur('admin'));

    $this->post('/clients', ['nom' => '', 'email' => 'pas-un-email'])->assertSessionHasErrors(['nom', 'email']);
    $this->post('/clients', ['nom' => 'Client Test'])->assertSessionHasNoErrors();
    $this->post('/produits', ['designation' => 'X', 'prix_unitaire' => -5])->assertSessionHasErrors('prix_unitaire');
    $this->post('/produits', ['designation' => 'X', 'prix_unitaire' => 5, 'stock' => ''])->assertSessionHasNoErrors();

    expect(Client::count())->toBe(1)->and(Produit::sole()->stock)->toBe(0);
});
