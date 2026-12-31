<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            ['name' => 'voir-dashboard',   'group' => 'Tableau de bord'],

            // Factures
            ['name' => 'voir-factures',    'group' => 'Factures'],
            ['name' => 'creer-factures',   'group' => 'Factures'],
            ['name' => 'modifier-factures','group' => 'Factures'],
            ['name' => 'supprimer-factures','group'=> 'Factures'],
            ['name' => 'exporter-factures','group' => 'Factures'],

            // Clients
            ['name' => 'voir-clients',     'group' => 'Clients'],
            ['name' => 'creer-clients',    'group' => 'Clients'],
            ['name' => 'modifier-clients', 'group' => 'Clients'],
            ['name' => 'supprimer-clients','group' => 'Clients'],

            // Produits
            ['name' => 'voir-produits',    'group' => 'Produits'],
            ['name' => 'creer-produits',   'group' => 'Produits'],
            ['name' => 'modifier-produits','group' => 'Produits'],
            ['name' => 'supprimer-produits','group'=> 'Produits'],

            // Rapports
            ['name' => 'voir-rapports',    'group' => 'Rapports'],

            // Administration
            ['name' => 'gerer-utilisateurs','group'=> 'Administration'],
            ['name' => 'gerer-roles',      'group' => 'Administration'],
            ['name' => 'voir-historique',  'group' => 'Administration'],
            ['name' => 'gerer-parametres', 'group' => 'Administration'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm['name'], 'guard_name' => 'web'], ['group' => $perm['group']]);
        }

        // Rôle Admin — toutes les permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        // Rôle Gestionnaire
        $gestionnaire = Role::firstOrCreate(['name' => 'gestionnaire', 'guard_name' => 'web']);
        $gestionnaire->syncPermissions([
            'voir-dashboard',
            'voir-factures','creer-factures','modifier-factures','exporter-factures',
            'voir-clients','creer-clients','modifier-clients',
            'voir-produits','creer-produits','modifier-produits',
            'voir-rapports',
        ]);

        // Rôle Lecteur
        $lecteur = Role::firstOrCreate(['name' => 'lecteur', 'guard_name' => 'web']);
        $lecteur->syncPermissions([
            'voir-dashboard',
            'voir-factures','exporter-factures',
            'voir-clients',
            'voir-produits',
            'voir-rapports',
        ]);

        // Assigner le rôle Spatie aux utilisateurs existants
        User::all()->each(function (User $user) {
            if (!$user->hasAnyRole(['admin','gestionnaire','lecteur'])) {
                $user->assignRole($user->role ?? 'lecteur');
            }
        });

        $this->command->info('Rôles et permissions créés avec succès.');
    }
}
