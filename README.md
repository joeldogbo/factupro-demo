# FactuPro Démo

> **Projet de démonstration.** L'entreprise, les clients, les produits et les montants fournis sont inventés.

Application web de gestion de factures : clients, produits, factures, export PDF, rôles et permissions.

## Captures d'écran

Emplacements prévus. Déposer les images dans `docs/captures/`, puis remplacer chaque ligne « à ajouter » par l'image.

| Écran | Fichier attendu | Image |
|---|---|---|
| Tableau de bord | `docs/captures/tableau-de-bord.png` | _à ajouter_ |
| Création d'une facture | `docs/captures/nouvelle-facture.png` | _à ajouter_ |
| Facture en PDF | `docs/captures/facture-pdf.png` | _à ajouter_ |

## Fonctions

- **Factures** : vente, proforma et bordereau de livraison ; création, modification et suppression des brouillons, duplication, recherche, filtres et tri.
- **Calcul côté serveur** : total HT, remise en FCFA déduite avant la TVA, TVA, total TTC.
- **Statuts** : brouillon, envoyée, payée, annulée. Payée et annulée sont définitifs.
- **PDF** : téléchargement au format A4.
- **Stock** : diminué quand la facture est envoyée ou payée, remis si elle est annulée. Les proformas et les prestations ne le modifient pas.
- **Clients et produits** : création, modification, suppression, recherche et filtres. Un client qui a des factures ne peut pas être supprimé.
- **Utilisateurs, rôles et permissions** : trois rôles fournis et rôles personnalisés.
- **Notifications** dans l'application pour les administrateurs, à la création et au paiement d'une facture.
- **Historique** des créations, modifications, suppressions et changements de statut.
- **Installable** sur mobile et ordinateur (manifeste web). Une connexion reste nécessaire.

### Limites connues

- La table `paiements` contient des données de démonstration, mais aucun écran ne permet de saisir un paiement.
- Les coordonnées de l'entreprise se modifient dans le seeder ou en base : il n'y a pas d'écran de paramètres.
- Les permissions `voir-rapports` et `gerer-parametres` existent, mais ne correspondent à aucun écran.
- Les messages de validation du framework sont en anglais.
- Bootstrap, les icônes, la police et SweetAlert2 sont chargés depuis un CDN.

## Technologies

| Élément | Version |
|---|---|
| PHP | 8.2 minimum |
| Laravel | 12.78.0 |
| Laravel Breeze (base de l'authentification) | 2.4.3 |
| Spatie Laravel Permission | 6.25.0 |
| barryvdh/laravel-dompdf | 3.1.2 |
| Dompdf | 3.1.6 |
| Pest | 3.8.7 |
| Bootstrap | 5.3.3 |
| Bootstrap Icons | 1.11.3 |
| SweetAlert2 | 11.x |
| Base de données | MySQL ou MariaDB ; SQLite pour les tests |

Les versions PHP exactes sont celles de `composer.lock`. Le projet n'utilise pas Node.js.

## Installation

Prérequis : PHP 8.2 ou plus, Composer 2, MySQL ou MariaDB.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Créer une base vide, puis renseigner `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `.env` :

```sql
CREATE DATABASE factupro_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed
php artisan serve
```

L'application est disponible sur `http://localhost:8000`.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe | Droits |
|---|---|---|---|
| Administrateur | `admin@example.com` | `password` | Tout |
| Gestionnaire | `gestionnaire@example.com` | `password` | Crée et modifie, ne supprime pas |
| Lecteur | `lecteur@example.com` | `password` | Consulte et exporte en PDF |

Ces comptes sont publics : ne pas les utiliser en production. Il n'y a pas d'inscription libre, l'administrateur crée les comptes.

## Tests

```bash
php artisan test
```

Les tests utilisent une base SQLite en mémoire. Ils couvrent notamment les totaux, les accès interdits, le PDF, la duplication et la connexion. Le workflow `.github/workflows/tests.yml` les lance à chaque push et pull request.

## Documentation

Voir le [manuel utilisateur](MANUEL_UTILISATEUR.md).
