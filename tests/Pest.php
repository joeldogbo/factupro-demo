<?php

use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Models\User;
use Database\Seeders\RolesPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * Crée un utilisateur avec un rôle réel. Sans rôle, il n'a aucune permission.
 */
function utilisateur(?string $role = null): User
{
    if (! Spatie\Permission\Models\Role::where('name', 'admin')->exists()) {
        test()->seed(RolesPermissionsSeeder::class);
    }

    $utilisateur = User::factory()->create($role ? ['role' => $role] : []);
    if ($role) {
        $utilisateur->assignRole($role);
    }

    return $utilisateur;
}

/**
 * Données de formulaire valides : 2 x 1000 FCFA, TVA 18 %.
 */
function donneesFacture(array $remplacements = []): array
{
    return array_merge([
        'client_id' => (Client::first() ?? Client::factory()->create())->id,
        'type' => 'vente',
        'date_facture' => '2026-01-10',
        'taux_tva' => 18,
        'remise' => 0,
        'produit_id' => [(Produit::first() ?? Produit::factory()->create())->id],
        'quantite' => [2],
        'prix_unitaire' => [1000],
    ], $remplacements);
}

/**
 * Crée une facture par la vraie route, avec l'utilisateur connecté.
 */
function creerFacture(array $remplacements = []): Facture
{
    test()->post('/factures', donneesFacture($remplacements))->assertSessionHasNoErrors()->assertRedirect();

    return Facture::latest('id')->first();
}
