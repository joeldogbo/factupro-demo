<?php

use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

test('la racine redirige vers le tableau de bord, puis vers la connexion', function () {
    $this->get('/')->assertRedirect('/dashboard');
    $this->get('/dashboard')->assertRedirect('/login');
});

test('toutes les routes exigent une connexion, sauf celles de l\'authentification', function () {
    $publiques = ['/', 'up', 'login', 'forgot-password', 'reset-password', 'reset-password/{token}', 'storage/{path}'];

    $ouvertes = collect(Route::getRoutes()->getRoutes())
        ->reject(fn ($route) => in_array('auth', $route->gatherMiddleware(), true))
        ->map->uri()->unique()->diff($publiques)->values()->all();

    expect($ouvertes)->toBe([]);
});

test('l\'inscription publique n\'existe pas', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', ['name' => 'X', 'email' => 'x@example.com'])->assertNotFound();
});

test('un utilisateur sans permission ne peut ni créer ni supprimer une facture', function () {
    $this->actingAs(utilisateur('admin'));
    $facture = creerFacture();
    $this->actingAs(utilisateur());

    $this->get('/factures/create')->assertForbidden();
    $this->post('/factures', donneesFacture())->assertForbidden();
    $this->post('/factures', [])->assertForbidden();
    $this->delete("/factures/{$facture->id}")->assertForbidden();

    expect(Facture::count())->toBe(1);
});

test('un utilisateur sans permission est refusé partout', function () {
    $this->actingAs(utilisateur('admin'));
    $facture = creerFacture();
    $client = Client::first();
    $produit = Produit::first();
    $autre = User::first();
    $role = Role::first();
    $this->actingAs(utilisateur());

    $routes = [
        ['get', '/dashboard'], ['get', '/historique'], ['get', '/manuel'], ['get', '/manuel/download'],
        ['get', "/factures/{$facture->id}/pdf"], ['post', "/factures/{$facture->id}/dupliquer"], ['patch', "/factures/{$facture->id}/statut"],
    ];
    foreach (['factures' => $facture, 'clients' => $client, 'produits' => $produit, 'users' => $autre, 'roles' => $role] as $nom => $modele) {
        array_push($routes, ['get', "/$nom"], ['get', "/$nom/create"], ['post', "/$nom"], ['get', "/$nom/{$modele->id}/edit"], ['put', "/$nom/{$modele->id}"], ['delete', "/$nom/{$modele->id}"]);
        if (! in_array($nom, ['users', 'roles'])) {
            $routes[] = ['get', "/$nom/{$modele->id}"];
        }
    }

    foreach ($routes as [$methode, $url]) {
        expect($this->{$methode}($url)->status())->toBe(403, "$methode $url");
    }
});

test('le gestionnaire crée des factures mais ne supprime rien et n\'administre pas', function () {
    $this->actingAs(utilisateur('gestionnaire'));
    $facture = creerFacture();

    $this->delete("/factures/{$facture->id}")->assertForbidden();
    $this->delete("/clients/{$facture->client_id}")->assertForbidden();
    $this->get('/users')->assertForbidden();
    $this->get('/roles')->assertForbidden();
});

test('le lecteur consulte et exporte, sans rien modifier', function () {
    $this->actingAs(utilisateur('admin'));
    $facture = creerFacture();
    $this->actingAs(utilisateur('lecteur'));

    $this->get("/factures/{$facture->id}")->assertOk();
    $this->get("/factures/{$facture->id}/pdf")->assertOk();
    $this->put("/factures/{$facture->id}", donneesFacture())->assertForbidden();
    $this->patch("/factures/{$facture->id}/statut", ['statut' => 'payée'])->assertForbidden();
    $this->post("/factures/{$facture->id}/dupliquer")->assertForbidden();
});

test('le PDF exige la permission d\'export', function () {
    $this->actingAs(utilisateur('admin'));
    $facture = creerFacture();
    Role::findByName('lecteur')->revokePermissionTo('exporter-factures');

    $this->actingAs(utilisateur('lecteur'))->get("/factures/{$facture->id}/pdf")->assertForbidden();
});

test('un client ou un compte lié à des factures ne peut pas être supprimé', function () {
    $admin = utilisateur('admin');
    $gestionnaire = utilisateur('gestionnaire');
    $this->actingAs($gestionnaire);
    $facture = creerFacture();

    $this->delete('/profile', ['password' => 'password'])->assertSessionHas('error');
    $this->actingAs($admin);
    $this->delete("/users/{$gestionnaire->id}")->assertSessionHas('error');
    $this->delete("/clients/{$facture->client_id}")->assertSessionHas('error');

    expect(Facture::count())->toBe(1)->and($gestionnaire->fresh())->not->toBeNull();
});

test('le dernier administrateur ne peut pas supprimer son compte', function () {
    $admin = utilisateur('admin');

    $this->actingAs($admin)->delete('/profile', ['password' => 'password'])->assertSessionHas('error');

    expect($admin->fresh())->not->toBeNull();
});

test('un rôle personnalisé peut être attribué', function () {
    $this->actingAs(utilisateur('admin'));
    $this->post('/roles', ['name' => 'comptable', 'permissions' => ['voir-factures']])->assertSessionHasNoErrors();

    $this->post('/users', [
        'name' => 'Comptable', 'email' => 'comptable@example.com', 'role' => 'comptable',
        'password' => 'motdepasse', 'password_confirmation' => 'motdepasse',
    ])->assertSessionHasNoErrors();

    $comptable = User::where('email', 'comptable@example.com')->sole();
    $this->actingAs($comptable)->get('/factures')->assertOk();
    $this->get('/clients')->assertForbidden();
});

test('on ne peut pas s\'accorder plus de droits que les siens', function () {
    $admin = utilisateur('admin');
    Role::create(['name' => 'rh'])->syncPermissions(['gerer-utilisateurs', 'gerer-roles']);
    $this->actingAs(utilisateur('rh'));

    $this->post('/users', [
        'name' => 'Pirate', 'email' => 'pirate@example.com', 'role' => 'admin',
        'password' => 'motdepasse', 'password_confirmation' => 'motdepasse',
    ])->assertForbidden();
    $this->delete("/users/{$admin->id}")->assertForbidden();
    $this->put('/roles/'.Role::findByName('rh')->id, ['name' => 'rh', 'permissions' => ['supprimer-factures']])->assertForbidden();
});
