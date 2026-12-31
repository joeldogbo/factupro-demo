# Manuel Utilisateur
## FactuPro Démo — Application de Gestion des Factures

> **Version** : 1.0 · **Date** : Mai 2026 · **Auteur** : FactuPro Démo

---

## Table des matières

1. [Introduction](#1-introduction)
2. [Accès à l'application](#2-accès-à-lapplication)
3. [Connexion et déconnexion](#3-connexion-et-déconnexion)
4. [Interface générale](#4-interface-générale)
5. [Tableau de bord](#5-tableau-de-bord)
6. [Gestion des factures](#6-gestion-des-factures)
7. [Gestion des clients](#7-gestion-des-clients)
8. [Gestion des produits & services](#8-gestion-des-produits--services)
9. [Notifications](#9-notifications)
10. [Administration (Admin uniquement)](#10-administration-admin-uniquement)
11. [Mon profil](#11-mon-profil)
12. [Installer l'application (PWA)](#12-installer-lapplication-pwa)
13. [Workflow optimal recommandé](#13-workflow-optimal-recommandé)
14. [Droits par rôle — tableau récapitulatif](#14-droits-par-rôle--tableau-récapitulatif)
15. [Résolution des problèmes courants](#15-résolution-des-problèmes-courants)

---

## 1. Introduction

**FactuPro Démo** est une application web de gestion commerciale qui permet de :

- Créer et gérer des **factures de vente**, **proformas** et **bordereaux de livraison**
- Gérer un **catalogue de clients** et de **produits/services**
- Suivre le cycle de vie des factures (brouillon → envoyée → payée)
- Exporter des documents au format **PDF**
- Recevoir des **notifications** sur les activités importantes
- Consulter un **historique** complet de toutes les actions

L'application fonctionne entièrement dans le navigateur web et peut également être **installée sur mobile** comme une application native (PWA).

---

## 2. Accès à l'application

### Adresse web
Ouvrez votre navigateur (Chrome, Edge, Firefox ou Safari) et accédez à l'URL de l'application :

```
http://localhost:8000     ← en développement local
https://votre-domaine.com ← en production
```

### Comptes utilisateurs par défaut

| Nom | Email | Mot de passe | Rôle |
|---|---|---|---|
| Admin Démo | admin@example.com | password | Administrateur |
| Gestionnaire | gestionnaire@example.com | password | Gestionnaire |
| Lecteur | lecteur@example.com | password | Lecteur |

> **Important** : Changez les mots de passe dès la première connexion en production.

---

## 3. Connexion et déconnexion

### 3.1 Se connecter

1. Ouvrez l'application dans votre navigateur
2. Vous arrivez automatiquement sur la **page de connexion**
3. Saisissez votre **adresse e-mail**
4. Saisissez votre **mot de passe**
5. Cochez **"Se souvenir de moi"** si vous souhaitez rester connecté
6. Cliquez sur **"Se connecter"**

Vous êtes redirigé vers le **Tableau de bord** si les identifiants sont corrects.

> En cas d'erreur, un message rouge s'affiche sous les champs. Vérifiez votre saisie.

### 3.2 Mot de passe oublié

1. Cliquez sur **"Mot de passe oublié ?"** sous le formulaire
2. Entrez votre adresse e-mail
3. Cliquez sur **"Envoyer le lien"**
4. Ouvrez l'e-mail reçu et cliquez sur le lien de réinitialisation
5. Saisissez votre nouveau mot de passe (deux fois pour confirmation)
6. Cliquez sur **"Réinitialiser"** et reconnectez-vous

### 3.3 Se déconnecter

**Méthode 1 — Depuis la topbar** :
1. Cliquez sur votre **avatar / nom** en haut à droite
2. Dans le menu déroulant, cliquez sur **"Déconnexion"** (icône rouge)

**Méthode 2 — Depuis la sidebar** :
1. En bas de la barre latérale gauche, cliquez sur l'**icône de déconnexion** (→) à côté de votre nom

> La déconnexion est immédiate et vous redirige vers la page de connexion.

---

## 4. Interface générale

L'interface se compose de 4 zones principales :

```
┌─────────────────────────────────────────────────────────────────┐
│  SIDEBAR (gauche)  │           TOPBAR (haut)                    │
│                    │─────────────────────────────────────────────│
│  • Logo FactuPro Démo  │  Fil d'Ariane / Notifications / Profil     │
│  • Navigation      │─────────────────────────────────────────────│
│  • Tableau de bord │                                             │
│  • Factures        │           CONTENU PRINCIPAL                 │
│  • Clients         │                                             │
│  • Produits        │                                             │
│  • [Admin]         │                                             │
│  • Utilisateurs    │                                             │
│  • Rôles           │                                             │
│  • Historique      │                                             │
│                    │─────────────────────────────────────────────│
│  Votre profil      │   BOTTOM NAV (mobile uniquement)            │
└─────────────────────────────────────────────────────────────────┘
```

### 4.1 La sidebar (barre latérale)

La barre latérale verte foncée à gauche contient tous les liens de navigation.

- **Sur desktop** : toujours visible
- **Sur mobile/tablette** : cachée par défaut, s'ouvre en appuyant sur l'icône ☰ en haut à gauche

Sections de navigation :
| Section | Liens disponibles |
|---|---|
| **Principal** | Tableau de bord, Factures |
| **Catalogue** | Clients, Produits |
| **Administration** | Utilisateurs, Rôles & Permissions, Historique *(admin seulement)* |

En bas de la sidebar : votre **avatar**, votre **nom** et votre **rôle**, ainsi que le bouton de déconnexion.

### 4.2 La topbar (barre supérieure)

| Élément | Description |
|---|---|
| **☰ (hamburger)** | Ouvre la sidebar sur mobile |
| **Fil d'Ariane** | Indique votre position dans l'application |
| **Date du jour** | Affichée au centre (masquée sur mobile) |
| **Cloche 🔔** | Ouvre le panneau des notifications |
| **Avatar + Nom** | Ouvre le menu profil (profil / déconnexion) |

### 4.3 La bottom nav (mobile uniquement)

Sur smartphone et tablette, une barre de navigation fixe apparaît en bas de l'écran avec 4 ou 5 icônes : Dashboard, Factures, Clients, Produits (et Admin pour les administrateurs). L'icône active est soulignée en vert.

### 4.4 Messages de confirmation

L'application utilise des fenêtres de confirmation pour les actions importantes :
- **Vert** ✓ → Action réussie (disparaît automatiquement après 3 secondes)
- **Rouge** ✗ → Erreur ou accès refusé
- **Orange** ⚠ → Confirmation requise avant suppression

---

## 5. Tableau de bord

Le tableau de bord est la première page que vous voyez après connexion. Il vous donne une vue d'ensemble instantanée.

### 5.1 Les 4 cartes de statistiques

| Carte | Couleur | Information affichée |
|---|---|---|
| **Total Factures** | Vert | Nombre total de factures (toutes périodes) |
| **Factures Payées** | Bleu | Nombre de factures au statut "Payée" + % du total |
| **En Cours** | Orange | Factures envoyées mais pas encore payées |
| **Chiffre d'Affaires** | Violet | Somme des factures payées (en k FCFA) |

### 5.2 La barre de progression

En dessous des cartes, une barre verte indique le **taux de paiement** global (% de factures payées par rapport au total). Elle affiche aussi le nombre exact de factures payées vs en cours.

### 5.3 Actions rapides

3 boutons d'accès direct :
- **Nouvelle Facture** (vert) → Crée une facture immédiatement
- **Nouveau Client** (bleu) → Ajoute un client au catalogue
- **Nouveau Produit** (orange) → Ajoute un produit/service

### 5.4 Aperçu (mini-stats)

Un panneau affiche :
- Nombre de clients actifs
- Nombre de produits/services
- Nombre de factures en brouillon
- Nombre de factures annulées

### 5.5 Factures récentes

Tableau des dernières factures avec : numéro, client, type, montant TTC, statut, date. Cliquez sur une ligne pour ouvrir la facture.

---

## 6. Gestion des factures

### 6.1 Accéder à la liste des factures

Cliquez sur **"Factures"** dans la sidebar ou dans la bottom nav.

**Filtres disponibles** (panneau en haut de page) :
- **Recherche** : numéro de facture ou nom du client
- **Type** : Vente / Proforma / Bordereau
- **Statut** : Brouillon / Envoyée / Payée / Annulée
- **Date début / Date fin** : filtrer par période

**Tri des colonnes** : cliquez sur l'en-tête d'une colonne (N°, Date, Échéance, Montant TTC, Statut, Type) pour trier. Cliquez à nouveau pour inverser l'ordre.

**Pagination** : choisissez 10 / 20 / 50 / Tous résultats par page via les boutons en bas du tableau.

---

### 6.2 Créer une nouvelle facture

> **Prérequis** : Avoir au moins un **client** et un **produit** enregistrés.

**Étape 1 — Accéder au formulaire**

Cliquez sur **"+ Nouvelle facture"** depuis :
- Le bouton vert en haut de la liste des factures
- Le bouton vert en haut du tableau de bord
- L'action rapide "Nouvelle Facture" du tableau de bord

**Étape 2 — Informations générales**

| Champ | Obligatoire | Description |
|---|---|---|
| **Type de document** | Oui | Facture de vente / Proforma / Bordereau |
| **Date** | Oui | Date de la facture (pré-remplie à aujourd'hui) |
| **Date d'échéance** | Non | Limite de paiement (doit être ≥ date de facture) |

**Étape 3 — Client**

- Sélectionnez le client dans la liste déroulante (filtrée par code ou nom)
- Si le client n'existe pas encore, cliquez sur **"Nouveau client"** (s'ouvre dans un nouvel onglet) puis revenez et rechargez la liste

**Étape 4 — Lignes de produits/services**

Chaque ligne représente un article ou une prestation :

1. **Sélectionnez un produit** dans la liste déroulante → le prix unitaire se remplit automatiquement
2. **Modifiez la quantité** (minimum 1)
3. **Ajustez le prix unitaire** si nécessaire
4. Le **total de la ligne** se calcule automatiquement (quantité × prix)
5. Ajoutez une **description** optionnelle pour préciser la ligne
6. Cliquez sur **"+ Ajouter une ligne"** pour ajouter d'autres articles
7. Cliquez sur **✕** (croix rouge) pour supprimer une ligne

**Étape 5 — Récapitulatif (colonne droite)**

Le panneau de droite se met à jour pendant la saisie :

| Champ | Description |
|---|---|
| **Sous-total HT** | Somme de toutes les lignes |
| **TVA (%)** | Taux de TVA (défaut : 18%) — modifiable |
| **Remise globale** | Remise en FCFA déduite du total HT, avant la TVA |
| **Total TTC** | Montant final à payer |

**Étape 6 — Notes (optionnel)**

- **Notes** : message visible sur la facture imprimée (ex : "Merci pour votre confiance")
- **Conditions de paiement** : modalités de règlement (ex : "Paiement à 30 jours")

**Étape 7 — Enregistrer**

Cliquez sur **"Créer la facture"** (bouton vert en bas du récapitulatif).

La facture est créée avec le statut **Brouillon** et reçoit automatiquement un numéro (ex : `FAC-2026-0001`).

> **Types de numérotation** :
> - Facture de vente → `FAC-YYYY-NNNN`
> - Proforma → `PRO-YYYY-NNNN`
> - Bordereau → `BL-YYYY-NNNN`

---

### 6.3 Consulter une facture

Cliquez sur le **numéro** d'une facture dans la liste. La page de détail affiche :

**Colonne gauche — Aperçu de la facture :**
- En-tête de l'entreprise (FactuPro Démo)
- Informations client destinataire
- Tableau des lignes avec désignation, quantité, prix unitaire, total
- Sous-total HT, TVA, remise, **Total TTC**
- Notes et conditions

**Colonne droite — Panneau d'actions :**
- Boutons pour **changer le statut**
- Métadonnées (créé par, créé le, modifié le, nb lignes)
- Zone de suppression *(visible seulement si brouillon)*

**Boutons d'action (haut de page) :**

| Bouton | Action |
|---|---|
| **PDF** | Télécharge ou ouvre la facture en PDF |
| **Modifier** | Édite la facture *(seulement si brouillon)* |
| **Dupliquer** | Crée une copie en brouillon |
| **Retour** | Revient à la liste |

---

### 6.4 Cycle de vie d'une facture — les statuts

Une facture passe par les statuts suivants dans l'ordre logique :

```
[BROUILLON] ──► [ENVOYÉE] ──► [PAYÉE]
      │                │
      └────────────────┴──► [ANNULÉE]
```

| Statut | Couleur | Signification | Actions possibles |
|---|---|---|---|
| **Brouillon** | Gris | Facture en cours de préparation | Modifier, Envoyer, Payer, Annuler, Supprimer |
| **Envoyée** | Bleu | Facture transmise au client | Marquer Payée, Annuler, Dupliquer |
| **Payée** | Vert | Paiement reçu et confirmé | Dupliquer uniquement |
| **Annulée** | Rouge | Facture annulée | Dupliquer uniquement |

**Pour changer le statut :**
1. Ouvrez la facture (page de détail)
2. Dans le panneau de droite, rubrique **"Changer le statut"**
3. Cliquez sur le bouton correspondant au nouveau statut souhaité
4. Le changement est immédiat

> **Règle importante** : Une facture dont le statut n'est **plus "Brouillon"** ne peut plus être modifiée ni supprimée. **Payée** et **Annulée** sont des statuts définitifs. Le passage à Envoyée ou Payée est refusé si le stock est insuffisant (sauf proforma).

---

### 6.5 Télécharger une facture en PDF

1. Ouvrez la facture concernée
2. Cliquez sur le bouton **"PDF"** (rouge, icône de fichier) en haut de page
3. Le PDF s'ouvre dans un nouvel onglet ou se télécharge selon votre navigateur

Le PDF contient : en-tête FactuPro Démo, coordonnées client, tableau des lignes, totaux HT/TVA/TTC, notes.

---

### 6.6 Modifier une facture

> Seulement possible pour les factures au statut **Brouillon**.

1. Ouvrez la facture
2. Cliquez sur **"Modifier"** (bouton orange)
3. Modifiez les champs souhaités (même interface que la création)
4. Cliquez sur **"Mettre à jour"**

---

### 6.7 Dupliquer une facture

La duplication crée une **copie identique** en statut Brouillon, avec un nouveau numéro et la date d'aujourd'hui. Le délai d'échéance est conservé.

1. Ouvrez la facture source
2. Cliquez sur **"Dupliquer"**
3. Une fenêtre de confirmation apparaît → cliquez **"Confirmer"**
4. Vous êtes redirigé vers la nouvelle facture (brouillon)

Utile pour : créer des factures récurrentes, refacturer un client similaire, créer une version modifiée d'une facture envoyée.

---

### 6.8 Supprimer une facture

> Seulement possible pour les factures au statut **Brouillon**.

1. Ouvrez la facture concernée
2. En bas du panneau droit, dans **"Zone dangereuse"**, cliquez sur **"Supprimer la facture"**
3. Une fenêtre de confirmation s'affiche → cliquez **"Supprimer"**
4. La facture est définitivement supprimée (action irréversible)

---

## 7. Gestion des clients

### 7.1 Accéder à la liste des clients

Cliquez sur **"Clients"** dans la sidebar.

**Filtres disponibles :**
- **Recherche** : nom, prénom, code client, email, téléphone
- **Ville** : filtre par ville (liste déroulante des villes existantes)
- **Tri** : Nom, Code, Email, Ville, Date d'inscription

---

### 7.2 Ajouter un nouveau client

1. Cliquez sur **"+ Nouveau client"** (bouton vert, haut de page)
2. Remplissez le formulaire :

| Champ | Obligatoire | Description |
|---|---|---|
| **Nom** | Oui | Nom de famille ou raison sociale |
| **Prénom** | Non | Prénom (particuliers) |
| **Téléphone** | Non | Numéro de contact |
| **Email** | Non | Adresse e-mail |
| **Adresse** | Non | Adresse physique |
| **Ville** | Non | Ville |

3. Cliquez sur **"Enregistrer"**

Le code client est généré automatiquement (`CLI-0001`, `CLI-0002`, etc.).

---

### 7.3 Consulter la fiche d'un client

Cliquez sur le **nom** d'un client dans la liste. La fiche affiche :
- Informations de contact complètes
- **Historique de toutes les factures** associées à ce client (numéro, type, montant, statut)

---

### 7.4 Modifier un client

1. Dans la liste, cliquez sur l'**icône crayon** (orange) à droite du client
2. Modifiez les informations
3. Cliquez sur **"Mettre à jour"**

---

### 7.5 Supprimer un client

1. Dans la liste, cliquez sur l'**icône poubelle** (rouge)
2. Confirmez la suppression dans la fenêtre qui apparaît

> **Attention** : La suppression est irréversible. Un client qui a des factures ne peut pas être supprimé.

---

## 8. Gestion des produits & services

### 8.1 Accéder à la liste des produits

Cliquez sur **"Produits"** dans la sidebar.

**Filtres disponibles :**
- **Recherche** : désignation, code produit, description
- **Unité** : filtre par unité (pièce, heure, forfait, etc.)
- **Stock** : Rupture (stock = 0) / Faible (1 à 5) / Disponible (> 5)
- **Tri** : Désignation, Code, Prix, Stock, Date

---

### 8.2 Ajouter un produit ou service

1. Cliquez sur **"+ Nouveau produit"**
2. Remplissez le formulaire :

| Champ | Obligatoire | Description |
|---|---|---|
| **Désignation** | Oui | Nom du produit ou de la prestation |
| **Description** | Non | Détails supplémentaires (apparaîtra sur la facture) |
| **Prix unitaire (FCFA)** | Oui | Prix de vente unitaire |
| **Unité** | Non | pièce / heure / forfait / mois… (défaut : pièce) |
| **Stock** | Non | Quantité en stock (0 si service) |

3. Cliquez sur **"Enregistrer"**

Le code produit est généré automatiquement (`PRD-0001`, `PRD-0002`, etc.).

> Pour les **prestations et services** (maintenance, consultation, etc.) : laissez le stock à 0 et choisissez l'unité "forfait", "heure" ou "session".

---

### 8.3 Modifier ou supprimer un produit

Même procédure que pour les clients : icône crayon pour modifier, icône poubelle pour supprimer.

---

## 9. Notifications

### 9.1 Accéder aux notifications

Cliquez sur l'**icône de cloche 🔔** dans la topbar (en haut à droite).

Un panneau déroulant s'ouvre et affiche les **8 dernières notifications** avec :
- Icône de type (facture)
- Message de la notification
- Temps écoulé (ex : "il y a 2 heures")
- Point vert = notification non lue

### 9.2 Actions disponibles

| Action | Description |
|---|---|
| **Cliquer une notification** | Marque comme lue et redirige vers la facture concernée |
| **"Tout marquer lu"** | Marque toutes les notifications comme lues en un clic |
| **"Voir toutes les notifications"** | Accède à la page complète des notifications |

### 9.3 Badge de compteur

Le **chiffre rouge/vert** sur la cloche indique le nombre de notifications non lues. Il disparaît quand toutes sont lues.

---

## 10. Administration *(Admin uniquement)*

Cette section n'est accessible qu'aux utilisateurs avec le rôle **Admin**.

### 10.1 Gestion des utilisateurs

**Accès** : Sidebar → Utilisateurs

#### Créer un utilisateur

1. Cliquez sur **"+ Nouvel utilisateur"**
2. Remplissez :
   - **Nom complet**
   - **Adresse e-mail** (doit être unique)
   - **Rôle** : Admin / Gestionnaire / Lecteur
   - **Mot de passe** + confirmation
3. Cliquez sur **"Créer"**

#### Modifier un utilisateur

1. Cliquez sur l'icône crayon à droite de l'utilisateur
2. Modifiez les informations (le mot de passe est optionnel lors de la modification)
3. Cliquez sur **"Mettre à jour"**

> **Règle de sécurité** : Vous ne pouvez pas modifier **votre propre rôle** pour éviter de vous verrouiller accidentellement.

#### Supprimer un utilisateur

1. Cliquez sur l'icône poubelle
2. Confirmez la suppression

> Vous ne pouvez pas supprimer **votre propre compte** depuis cet écran, ni un utilisateur qui a créé des factures.

---

### 10.2 Gestion des rôles & permissions

**Accès** : Sidebar → Rôles & Permissions

La page affiche :
- **Cartes par rôle** : nom, nombre d'utilisateurs, liste des permissions assignées
- **Matrice des permissions** : tableau comparatif de toutes les permissions par rôle

#### Les 3 rôles système (non modifiables)

| Rôle | Accès |
|---|---|
| **Admin** | Accès complet à toutes les fonctions |
| **Gestionnaire** | Créer/modifier factures, clients, produits — sans suppression, sans admin |
| **Lecteur** | Consultation uniquement (lecture seule) |

> Les rôles **admin**, **gestionnaire** et **lecteur** sont protégés : ils ne peuvent pas être renommés ni supprimés.

#### Créer un rôle personnalisé

1. Cliquez sur **"+ Nouveau rôle"**
2. Donnez un **nom** au rôle
3. Cochez les **permissions** à accorder (organisées par groupe)
4. Cliquez sur **"Créer"**

#### Modifier les permissions d'un rôle

1. Cliquez sur l'icône crayon du rôle
2. Cochez/décochez les permissions
3. Cliquez sur **"Mettre à jour"**

#### Liste complète des permissions

| Groupe | Permission | Description |
|---|---|---|
| Tableau de bord | `voir-dashboard` | Accès au tableau de bord |
| Factures | `voir-factures` | Consulter les factures |
| Factures | `creer-factures` | Créer de nouvelles factures |
| Factures | `modifier-factures` | Modifier et changer le statut |
| Factures | `supprimer-factures` | Supprimer les brouillons |
| Factures | `exporter-factures` | Télécharger en PDF |
| Clients | `voir-clients` | Consulter la liste des clients |
| Clients | `creer-clients` | Ajouter de nouveaux clients |
| Clients | `modifier-clients` | Modifier les fiches clients |
| Clients | `supprimer-clients` | Supprimer des clients |
| Produits | `voir-produits` | Consulter le catalogue |
| Produits | `creer-produits` | Ajouter des produits |
| Produits | `modifier-produits` | Modifier les produits |
| Produits | `supprimer-produits` | Supprimer des produits |
| Rapports | `voir-rapports` | Réservée : aucun écran de rapports pour l'instant |
| Administration | `gerer-utilisateurs` | Gérer les comptes utilisateurs |
| Administration | `gerer-roles` | Gérer les rôles et permissions |
| Administration | `voir-historique` | Consulter le journal d'activité |
| Administration | `gerer-parametres` | Modifier les paramètres |

---

### 10.3 Historique des activités

**Accès** : Sidebar → Historique

Le journal enregistre automatiquement **toutes les actions** effectuées dans l'application :
- Création, modification, suppression de factures / clients / produits / utilisateurs
- Qui a fait quoi et quand

**Filtres disponibles :**
- Recherche par action ou ressource
- Filtre par type d'action
- Filtre par période

---

## 11. Mon profil

**Accès** : Topbar → votre nom → "Mon profil"

Vous pouvez :

### Modifier vos informations
1. Onglet **"Informations du profil"**
2. Modifiez votre nom et/ou e-mail
3. Cliquez sur **"Sauvegarder"**

### Changer votre mot de passe
1. Onglet **"Mettre à jour le mot de passe"**
2. Saisissez votre **mot de passe actuel**
3. Saisissez le **nouveau mot de passe** (deux fois)
4. Cliquez sur **"Sauvegarder"**

> Le mot de passe doit contenir au moins **8 caractères**.

### Supprimer votre compte
1. Onglet **"Supprimer le compte"**
2. Confirmez avec votre mot de passe
3. Cliquez sur **"Supprimer mon compte"**

> Cette action est **irréversible**. Toutes vos données seront perdues.

---

## 12. Installer l'application (PWA)

L'application peut être installée sur votre appareil pour un accès rapide depuis l'écran d'accueil, comme une application native.

### Sur Android (Chrome ou Edge)

1. Ouvrez l'application dans Chrome ou Edge
2. Une bannière **"Installer FactuPro Démo"** apparaît automatiquement en bas
3. Appuyez sur **"Installer"**
4. L'icône apparaît sur votre écran d'accueil

Ou manuellement :
1. Appuyez sur le **menu ⋮** (3 points) en haut à droite
2. Choisissez **"Ajouter à l'écran d'accueil"**
3. Confirmez

### Sur iPhone / iPad (Safari)

1. Ouvrez l'application dans **Safari** (obligatoire)
2. Appuyez sur le bouton **Partager** (carré avec flèche vers le haut)
3. Faites défiler et appuyez sur **"Sur l'écran d'accueil"**
4. Confirmez avec **"Ajouter"**

### Sur Desktop (Chrome ou Edge)

1. Dans la barre d'adresse, cliquez sur l'**icône d'installation** (écran avec flèche)
2. Cliquez sur **"Installer"**
3. L'application s'ouvre dans sa propre fenêtre

### Raccourcis d'application

Une fois installée, maintenez appuyé l'icône pour accéder aux raccourcis :
- **Nouvelle Facture** → ouvre directement le formulaire de création
- **Tableau de bord** → accès direct au dashboard
- **Clients** → accès direct à la liste des clients

---

## 13. Workflow optimal recommandé

Pour un traitement optimal, respectez cet ordre de travail.

### Étape 1 — Configuration initiale *(à faire une seule fois)*

```
1. Connexion avec le compte Admin
2. Modifier le mot de passe Admin (profil)
3. Créer les comptes utilisateurs (gestionnaires, lecteurs)
4. Vérifier les rôles et permissions
```

### Étape 2 — Alimenter le catalogue *(avant de facturer)*

```
1. Aller dans Produits → ajouter tous les produits et services
   (avec prix unitaires à jour)
2. Aller dans Clients → enregistrer les clients
   (nom, email, téléphone, adresse)
```

### Étape 3 — Créer et gérer une facture *(flux standard)*

```
1. Tableau de bord → "Nouvelle Facture"
2. Choisir le type : Vente / Proforma / Bordereau
3. Sélectionner le client
4. Ajouter les lignes de produits
5. Ajuster la TVA et la remise si nécessaire
6. Ajouter les notes / conditions de paiement
7. Cliquer "Créer la facture" → statut : BROUILLON

8. Relire la facture en mode aperçu
9. Si correct → changer le statut en "ENVOYÉE"
10. Télécharger le PDF et l'envoyer au client

11. À la réception du paiement → changer le statut en "PAYÉE"
```

### Étape 4 — Suivi et reporting

```
1. Consulter le Tableau de bord régulièrement
   → surveiller les factures "En cours" (à encaisser)
   → suivre le chiffre d'affaires

2. Utiliser les filtres de la liste des factures :
   → Filtrer par statut "Envoyée" pour voir les impayés
   → Filtrer par période pour voir les factures du mois

3. Vérifier l'Historique (Admin) en cas de problème
```

### Résumé du flux en un schéma

```
CONFIGURATION     CATALOGUE         FACTURATION          SUIVI
─────────────     ─────────         ───────────          ─────
Créer users   →   Ajouter       →   Créer facture    →   Tableau de bord
Assigner rôles    produits          [BROUILLON]          Filtrer impayés
                  Ajouter           ↓                    Export PDF
                  clients           [ENVOYÉE]            Historique
                                    ↓
                                    [PAYÉE] ✓
```

### Bonnes pratiques

| Pratique | Pourquoi |
|---|---|
| Toujours créer en **Brouillon** d'abord | Permet de vérifier avant d'envoyer |
| Passer en **Envoyée** uniquement après validation | Le statut Envoyée bloque les modifications |
| Utiliser la **duplication** pour les récurrentes | Gain de temps, cohérence des données |
| Mettre à jour le statut dès paiement reçu | Tableau de bord toujours fidèle à la réalité |
| Nommer clairement les produits | Apparaissent tels quels sur les factures |
| Renseigner l'email client | Utile pour retrouver rapidement un client |

---

## 14. Droits par rôle — tableau récapitulatif

| Action | Admin | Gestionnaire | Lecteur |
|---|:---:|:---:|:---:|
| Voir le tableau de bord | ✅ | ✅ | ✅ |
| **Factures** | | | |
| Voir la liste des factures | ✅ | ✅ | ✅ |
| Créer une facture | ✅ | ✅ | ✗ |
| Modifier une facture | ✅ | ✅ | ✗ |
| Changer le statut | ✅ | ✅ | ✗ |
| Supprimer une facture | ✅ | ✗ | ✗ |
| Télécharger PDF | ✅ | ✅ | ✅ |
| Dupliquer une facture | ✅ | ✅ | ✗ |
| **Clients** | | | |
| Voir les clients | ✅ | ✅ | ✅ |
| Ajouter un client | ✅ | ✅ | ✗ |
| Modifier un client | ✅ | ✅ | ✗ |
| Supprimer un client | ✅ | ✗ | ✗ |
| **Produits** | | | |
| Voir les produits | ✅ | ✅ | ✅ |
| Ajouter un produit | ✅ | ✅ | ✗ |
| Modifier un produit | ✅ | ✅ | ✗ |
| Supprimer un produit | ✅ | ✗ | ✗ |
| **Administration** | | | |
| Gérer les utilisateurs | ✅ | ✗ | ✗ |
| Gérer les rôles | ✅ | ✗ | ✗ |
| Voir l'historique | ✅ | ✗ | ✗ |

---

## 15. Résolution des problèmes courants

### "403 — Accès non autorisé"

**Cause** : Votre rôle ne possède pas la permission nécessaire pour cette action.

**Solution** :
- Vérifiez votre rôle avec l'administrateur
- L'admin peut vérifier les permissions via Rôles & Permissions → Matrice

---

### "Je ne vois pas le bouton Modifier / Supprimer"

**Cause possible 1** : La facture n'est plus en statut **Brouillon**. Les factures envoyées, payées ou annulées ne peuvent plus être modifiées.

**Solution** : Si une modification est nécessaire, dupliquez la facture, modifiez la copie et annulez l'originale.

**Cause possible 2** : Votre rôle n'a pas la permission `modifier-factures` ou `supprimer-factures`.

---

### "Le client n'apparaît pas dans la liste lors de la création de facture"

**Cause** : Le client n'a pas encore été créé.

**Solution** :
1. Cliquez sur **"Nouveau client"** (bouton dans le formulaire de facture)
2. Créez le client dans le nouvel onglet
3. Revenez à votre facture et rechargez la page (F5)

---

### "Le prix ne se remplit pas automatiquement"

**Cause** : Le produit sélectionné n'a pas de prix unitaire défini.

**Solution** :
1. Allez dans **Produits**, trouvez le produit concerné
2. Cliquez sur **Modifier** et renseignez le prix unitaire
3. Revenez à votre facture

---

### "Je ne reçois pas de notifications"

**Cause** : Soit aucun événement n'a déclenché de notification, soit le service de notifications n'est pas démarré.

**Solution** : L'administrateur doit vérifier que la file d'attente est active :
```bash
php artisan queue:work
```

---

### "La page PDF ne s'ouvre pas"

**Cause possible** : Votre navigateur bloque les pop-ups.

**Solution** : Autorisez les pop-ups pour ce site dans les paramètres de votre navigateur, puis réessayez.

---

### "La liste des permissions est vide dans Rôles & Permissions"

**Cause** : Le seeder de permissions n'a pas été exécuté.

**Solution** (administrateur système) :
```bash
php artisan db:seed --class=RolesPermissionsSeeder
php artisan permission:cache-reset
```

---

*Manuel rédigé pour FactuPro Démo v1.0 · Mai 2026*
