<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40"
      lang="fr">
<head>
<meta charset="UTF-8">
<meta name="ProgId" content="Word.Document">
<meta name="Generator" content="Microsoft Word 15">
<!--[if gte mso 9]>
<xml>
  <w:WordDocument>
    <w:View>Print</w:View>
    <w:Zoom>100</w:Zoom>
    <w:DoNotOptimizeForBrowser/>
  </w:WordDocument>
</xml>
<![endif]-->
<style>
  /* Page layout */
  @page { margin: 2.5cm 2cm 2.5cm 2.5cm; mso-page-orientation: portrait; }
  @page Section1 { size: 21cm 29.7cm; margin: 2.5cm 2cm 2.5cm 2.5cm; }
  div.Section1 { page: Section1; }

  body {
    font-family: 'Calibri', 'Segoe UI', Arial, sans-serif;
    font-size: 11pt;
    color: #1a1a1a;
    line-height: 1.5;
    mso-fareast-font-family: 'Calibri';
  }

  /* ─── HEADINGS ─────────────────────────────────────────── */
  h1 {
    font-size: 22pt;
    font-weight: 700;
    color: #14532d;
    border-bottom: 3px solid #16a34a;
    padding-bottom: 8px;
    margin-top: 0;
    margin-bottom: 6pt;
    mso-style-name: "Heading 1";
    page-break-before: always;
  }
  h1.first { page-break-before: avoid; }

  h2 {
    font-size: 15pt;
    font-weight: 700;
    color: #166534;
    border-left: 4px solid #16a34a;
    padding-left: 10px;
    margin-top: 18pt;
    margin-bottom: 6pt;
    mso-style-name: "Heading 2";
  }

  h3 {
    font-size: 12pt;
    font-weight: 600;
    color: #1a2e1a;
    margin-top: 12pt;
    margin-bottom: 4pt;
    mso-style-name: "Heading 3";
  }

  h4 {
    font-size: 11pt;
    font-weight: 600;
    color: #166534;
    margin-top: 10pt;
    margin-bottom: 3pt;
  }

  /* ─── COVER PAGE ───────────────────────────────────────── */
  .cover {
    text-align: center;
    padding: 60pt 0 40pt;
    page-break-after: always;
  }
  .cover .logo-block {
    display: inline-block;
    width: 70pt;
    height: 70pt;
    background: #16a34a;
    border-radius: 16pt;
    line-height: 70pt;
    font-size: 32pt;
    font-weight: 800;
    color: #fff;
    text-align: center;
    margin-bottom: 20pt;
  }
  .cover h1 {
    font-size: 28pt;
    color: #14532d;
    border: none;
    padding: 0;
    margin-bottom: 4pt;
    page-break-before: avoid;
  }
  .cover .subtitle {
    font-size: 14pt;
    color: #16a34a;
    font-weight: 600;
    margin-bottom: 40pt;
  }
  .cover .meta {
    font-size: 10pt;
    color: #6b8c6b;
    line-height: 1.8;
  }
  .cover-line {
    border: none;
    border-top: 2px solid #16a34a;
    width: 120pt;
    margin: 20pt auto;
  }

  /* ─── TABLE OF CONTENTS ────────────────────────────────── */
  .toc {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 8pt;
    padding: 16pt 20pt;
    margin-bottom: 20pt;
    page-break-after: always;
  }
  .toc h2 {
    border: none;
    padding: 0;
    color: #14532d;
    font-size: 14pt;
    margin-top: 0;
  }
  .toc ol {
    margin: 0;
    padding-left: 20pt;
    columns: 2;
    mso-columns: 2;
  }
  .toc li {
    font-size: 10.5pt;
    color: #166534;
    margin-bottom: 3pt;
    line-height: 1.6;
  }

  /* ─── PARAGRAPHS ───────────────────────────────────────── */
  p {
    margin: 0 0 8pt;
    orphans: 2;
    widows: 2;
  }

  /* ─── TABLES ───────────────────────────────────────────── */
  table {
    border-collapse: collapse;
    width: 100%;
    margin: 10pt 0 14pt;
    font-size: 10pt;
  }
  th {
    background: #dcfce7;
    color: #14532d;
    font-weight: 700;
    border: 1px solid #86efac;
    padding: 7pt 10pt;
    text-align: left;
    mso-background-themecolor: accent6;
  }
  td {
    border: 1px solid #d4e8d4;
    padding: 6pt 10pt;
    vertical-align: top;
    color: #1a1a1a;
  }
  tr:nth-child(even) td { background: #f9fef9; }

  /* ─── CENTERED CHECKMARKS IN TABLES ───────────────────── */
  td.center { text-align: center; }

  /* ─── CODE / MONOSPACE ─────────────────────────────────── */
  code, pre {
    font-family: 'Consolas', 'Courier New', monospace;
    font-size: 9.5pt;
    background: #f4f7f4;
    color: #14532d;
  }
  pre {
    border: 1px solid #d4e8d4;
    border-left: 4px solid #16a34a;
    padding: 10pt 14pt;
    margin: 8pt 0 12pt;
    white-space: pre-wrap;
    word-wrap: break-word;
  }
  code {
    padding: 1pt 4pt;
    border-radius: 3pt;
  }

  /* ─── CALLOUT BOXES ────────────────────────────────────── */
  .info-box {
    background: #f0fdf4;
    border: 1px solid #86efac;
    border-left: 5px solid #16a34a;
    padding: 10pt 14pt;
    margin: 10pt 0;
    border-radius: 4pt;
    font-size: 10.5pt;
  }
  .warning-box {
    background: #fffbeb;
    border: 1px solid #fcd34d;
    border-left: 5px solid #d97706;
    padding: 10pt 14pt;
    margin: 10pt 0;
    border-radius: 4pt;
    font-size: 10.5pt;
  }
  .danger-box {
    background: #fff5f5;
    border: 1px solid #fca5a5;
    border-left: 5px solid #dc2626;
    padding: 10pt 14pt;
    margin: 10pt 0;
    border-radius: 4pt;
    font-size: 10.5pt;
  }

  /* ─── LISTS ────────────────────────────────────────────── */
  ul, ol {
    margin: 4pt 0 10pt;
    padding-left: 18pt;
  }
  li {
    margin-bottom: 3pt;
    font-size: 11pt;
  }

  /* ─── STEPS ────────────────────────────────────────────── */
  .step-list {
    counter-reset: step;
    list-style: none;
    padding: 0;
  }
  .step-list li {
    counter-increment: step;
    padding-left: 28pt;
    position: relative;
    margin-bottom: 6pt;
  }
  .step-list li::before {
    content: counter(step);
    position: absolute;
    left: 0;
    top: 0;
    width: 18pt;
    height: 18pt;
    background: #16a34a;
    color: #fff;
    border-radius: 50%;
    text-align: center;
    line-height: 18pt;
    font-size: 9pt;
    font-weight: 700;
  }

  /* ─── STATUS BADGES ────────────────────────────────────── */
  .badge {
    display: inline-block;
    padding: 2pt 7pt;
    border-radius: 99pt;
    font-size: 9pt;
    font-weight: 600;
  }
  .badge-green  { background: #dcfce7; color: #14532d; }
  .badge-blue   { background: #dbeafe; color: #1e3a8a; }
  .badge-gray   { background: #f3f4f6; color: #374151; }
  .badge-orange { background: #fef3c7; color: #92400e; }
  .badge-red    { background: #fee2e2; color: #7f1d1d; }

  /* ─── SECTION DIVIDER ──────────────────────────────────── */
  hr.divider {
    border: none;
    border-top: 1px solid #d4e8d4;
    margin: 14pt 0;
  }

  /* ─── FOOTER ───────────────────────────────────────────── */
  .doc-footer {
    margin-top: 30pt;
    padding-top: 10pt;
    border-top: 1px solid #d4e8d4;
    font-size: 9pt;
    color: #6b8c6b;
    text-align: center;
  }
</style>
</head>
<body>
<div class="Section1">

{{-- ═══════════════════════════════════════════════════════
     PAGE DE COUVERTURE
═══════════════════════════════════════════════════════ --}}
<div class="cover">
  <div class="logo-block">L</div>
  <h1 class="first">Manuel Utilisateur</h1>
  <div class="subtitle">FactuPro Démo — Application de Gestion des Factures</div>
  <hr class="cover-line">
  <div class="meta">
    <strong>Version</strong> : 1.0<br>
    <strong>Date</strong> : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}<br>
    <strong>Généré le</strong> : {{ now()->format('d/m/Y à H:i') }}<br>
    <strong>Société</strong> : FactuPro Démo<br>
    <strong>Contact</strong> : admin@example.com
  </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     TABLE DES MATIÈRES
═══════════════════════════════════════════════════════ --}}
<div class="toc">
  <h2>Table des matières</h2>
  <ol>
    <li>Introduction</li>
    <li>Accès à l'application</li>
    <li>Connexion et déconnexion</li>
    <li>Interface générale</li>
    <li>Tableau de bord</li>
    <li>Gestion des factures</li>
    <li>Gestion des clients</li>
    <li>Gestion des produits &amp; services</li>
    <li>Notifications</li>
    <li>Administration (Admin uniquement)</li>
    <li>Mon profil</li>
    <li>Installer l'application (PWA)</li>
    <li>Workflow optimal recommandé</li>
    <li>Droits par rôle — tableau récapitulatif</li>
    <li>Résolution des problèmes courants</li>
  </ol>
</div>

{{-- ═══════════════════════════════════════════════════════
     1. INTRODUCTION
═══════════════════════════════════════════════════════ --}}
<h1>1. Introduction</h1>
<p><strong>FactuPro Démo</strong> est une application web de gestion commerciale qui permet de :</p>
<ul>
  <li>Créer et gérer des <strong>factures de vente</strong>, <strong>proformas</strong> et <strong>bordereaux de livraison</strong></li>
  <li>Gérer un <strong>catalogue de clients</strong> et de <strong>produits/services</strong></li>
  <li>Suivre le cycle de vie des factures (brouillon → envoyée → payée)</li>
  <li>Exporter des documents au format <strong>PDF</strong></li>
  <li>Recevoir des <strong>notifications</strong> sur les activités importantes</li>
  <li>Consulter un <strong>historique</strong> complet de toutes les actions</li>
</ul>
<p>L'application fonctionne entièrement dans le navigateur web et peut être <strong>installée sur mobile</strong> comme une application native (PWA).</p>

{{-- ═══════════════════════════════════════════════════════
     2. ACCÈS
═══════════════════════════════════════════════════════ --}}
<h1>2. Accès à l'application</h1>

<h2>2.1 Adresse web</h2>
<p>Ouvrez votre navigateur (Chrome, Edge, Firefox ou Safari) et accédez à l'URL de l'application.</p>

<h2>2.2 Comptes utilisateurs par défaut</h2>
<table>
  <tr><th>Nom</th><th>Email</th><th>Mot de passe</th><th>Rôle</th></tr>
  <tr><td>Admin Démo</td><td>admin@example.com</td><td>password</td><td><span class="badge badge-red">Administrateur</span></td></tr>
  <tr><td>Gestionnaire</td><td>gestionnaire@example.com</td><td>password</td><td><span class="badge badge-orange">Gestionnaire</span></td></tr>
  <tr><td>Lecteur</td><td>lecteur@example.com</td><td>password</td><td><span class="badge badge-gray">Lecteur</span></td></tr>
</table>
<div class="warning-box"><strong>Important :</strong> Changez les mots de passe dès la première connexion en production.</div>

{{-- ═══════════════════════════════════════════════════════
     3. CONNEXION / DÉCONNEXION
═══════════════════════════════════════════════════════ --}}
<h1>3. Connexion et déconnexion</h1>

<h2>3.1 Se connecter</h2>
<ol class="step-list">
  <li>Ouvrez l'application dans votre navigateur — la page de connexion apparaît automatiquement.</li>
  <li>Saisissez votre <strong>adresse e-mail</strong>.</li>
  <li>Saisissez votre <strong>mot de passe</strong>.</li>
  <li>Cochez <em>"Se souvenir de moi"</em> si vous souhaitez rester connecté.</li>
  <li>Cliquez sur <strong>"Se connecter"</strong>.</li>
  <li>Vous êtes redirigé vers le <strong>Tableau de bord</strong>.</li>
</ol>
<div class="info-box">En cas d'erreur, un message rouge s'affiche sous les champs. Vérifiez la saisie de votre email et mot de passe.</div>

<h2>3.2 Mot de passe oublié</h2>
<ol class="step-list">
  <li>Cliquez sur <strong>"Mot de passe oublié ?"</strong> sous le formulaire de connexion.</li>
  <li>Entrez votre adresse e-mail et cliquez sur <strong>"Envoyer le lien"</strong>.</li>
  <li>Ouvrez l'e-mail reçu et cliquez sur le lien de réinitialisation.</li>
  <li>Saisissez votre nouveau mot de passe (deux fois pour confirmation).</li>
  <li>Cliquez sur <strong>"Réinitialiser"</strong> et reconnectez-vous.</li>
</ol>

<h2>3.3 Se déconnecter</h2>
<p><strong>Méthode 1 — Topbar :</strong> Cliquez sur votre avatar en haut à droite → <strong>"Déconnexion"</strong>.</p>
<p><strong>Méthode 2 — Sidebar :</strong> En bas de la barre latérale, cliquez sur l'icône de déconnexion (→) à côté de votre nom.</p>

{{-- ═══════════════════════════════════════════════════════
     4. INTERFACE GÉNÉRALE
═══════════════════════════════════════════════════════ --}}
<h1>4. Interface générale</h1>

<h2>4.1 Les 4 zones de l'interface</h2>
<table>
  <tr><th>Zone</th><th>Position</th><th>Description</th></tr>
  <tr><td><strong>Sidebar</strong></td><td>Gauche (fixe sur desktop)</td><td>Navigation principale, logo, profil</td></tr>
  <tr><td><strong>Topbar</strong></td><td>Haut (fixe)</td><td>Fil d'ariane, date, notifications, profil</td></tr>
  <tr><td><strong>Contenu</strong></td><td>Centre</td><td>Page active (tableau de bord, factures…)</td></tr>
  <tr><td><strong>Bottom Nav</strong></td><td>Bas (mobile seulement)</td><td>Raccourcis de navigation rapide</td></tr>
</table>

<h2>4.2 La sidebar (barre latérale verte)</h2>
<table>
  <tr><th>Section</th><th>Liens</th></tr>
  <tr><td><strong>Principal</strong></td><td>Tableau de bord, Factures</td></tr>
  <tr><td><strong>Catalogue</strong></td><td>Clients, Produits</td></tr>
  <tr><td><strong>Administration</strong> (admin)</td><td>Utilisateurs, Rôles &amp; Permissions, Historique</td></tr>
  <tr><td><strong>Aide</strong></td><td>Manuel utilisateur (téléchargement)</td></tr>
</table>
<p>Sur <strong>mobile/tablette</strong> : la sidebar est cachée et s'ouvre via le bouton ☰ en haut à gauche. Elle se referme automatiquement après avoir cliqué un lien.</p>

<h2>4.3 La topbar</h2>
<table>
  <tr><th>Élément</th><th>Description</th></tr>
  <tr><td>☰ Hamburger</td><td>Ouvre la sidebar sur mobile</td></tr>
  <tr><td>Fil d'ariane</td><td>Indique votre position dans l'application</td></tr>
  <tr><td>Date du jour</td><td>Affichée au centre (masquée sur mobile)</td></tr>
  <tr><td>Cloche 🔔</td><td>Ouvre le panneau des notifications</td></tr>
  <tr><td>Avatar + Nom</td><td>Menu profil (profil / déconnexion)</td></tr>
</table>

<h2>4.4 Messages système</h2>
<table>
  <tr><th>Couleur</th><th>Signification</th></tr>
  <tr><td><span class="badge badge-green">Vert ✓</span></td><td>Action réussie — disparaît après 3 secondes</td></tr>
  <tr><td><span class="badge badge-red">Rouge ✗</span></td><td>Erreur ou accès refusé</td></tr>
  <tr><td><span class="badge badge-orange">Orange ⚠</span></td><td>Confirmation requise avant suppression</td></tr>
</table>

{{-- ═══════════════════════════════════════════════════════
     5. TABLEAU DE BORD
═══════════════════════════════════════════════════════ --}}
<h1>5. Tableau de bord</h1>

<p>Première page après connexion. Donne une vue d'ensemble.</p>

<h2>5.1 Les 4 cartes statistiques</h2>
<table>
  <tr><th>Carte</th><th>Couleur</th><th>Information affichée</th></tr>
  <tr><td><strong>Total Factures</strong></td><td>Vert</td><td>Nombre total de factures (toutes périodes)</td></tr>
  <tr><td><strong>Factures Payées</strong></td><td>Bleu</td><td>Nombre de factures payées + % du total</td></tr>
  <tr><td><strong>En Cours</strong></td><td>Orange</td><td>Factures envoyées mais non encore payées</td></tr>
  <tr><td><strong>Chiffre d'Affaires</strong></td><td>Violet</td><td>Somme des factures payées (en k FCFA)</td></tr>
</table>

<h2>5.2 Barre de progression</h2>
<p>Indique le taux de paiement global (% de factures payées). Affiche le nombre exact de factures payées vs en cours.</p>

<h2>5.3 Actions rapides</h2>
<table>
  <tr><th>Bouton</th><th>Action</th></tr>
  <tr><td>Nouvelle Facture (vert)</td><td>Ouvre le formulaire de création de facture</td></tr>
  <tr><td>Nouveau Client (bleu)</td><td>Ouvre le formulaire d'ajout de client</td></tr>
  <tr><td>Nouveau Produit (orange)</td><td>Ouvre le formulaire d'ajout de produit</td></tr>
</table>

<h2>5.4 Aperçu (mini-statistiques)</h2>
<p>Affiche : nombre de clients, nombre de produits, factures en brouillon, factures annulées.</p>

<h2>5.5 Factures récentes</h2>
<p>Tableau des dernières factures. Cliquez sur une ligne pour ouvrir la facture correspondante.</p>

{{-- ═══════════════════════════════════════════════════════
     6. GESTION DES FACTURES
═══════════════════════════════════════════════════════ --}}
<h1>6. Gestion des factures</h1>

<h2>6.1 Accéder à la liste</h2>
<p>Cliquez sur <strong>"Factures"</strong> dans la sidebar.</p>
<table>
  <tr><th>Filtre</th><th>Description</th></tr>
  <tr><td>Recherche</td><td>Numéro de facture ou nom du client</td></tr>
  <tr><td>Type</td><td>Vente / Proforma / Bordereau</td></tr>
  <tr><td>Statut</td><td>Brouillon / Envoyée / Payée / Annulée</td></tr>
  <tr><td>Date début / fin</td><td>Filtrer par période</td></tr>
  <tr><td>Tri colonnes</td><td>Cliquez sur l'en-tête d'une colonne pour trier</td></tr>
  <tr><td>Pagination</td><td>10 / 20 / 50 / Tous résultats par page</td></tr>
</table>

<h2>6.2 Créer une nouvelle facture</h2>
<div class="info-box"><strong>Prérequis :</strong> Avoir au moins un client et un produit enregistrés dans le système.</div>

<h3>Étape 1 — Accéder au formulaire</h3>
<p>Cliquez sur <strong>"+ Nouvelle facture"</strong> depuis le bouton vert en haut de la liste des factures, ou depuis les actions rapides du tableau de bord.</p>

<h3>Étape 2 — Informations générales</h3>
<table>
  <tr><th>Champ</th><th>Obligatoire</th><th>Description</th></tr>
  <tr><td>Type de document</td><td class="center">✓</td><td>Facture de vente / Proforma / Bordereau de livraison</td></tr>
  <tr><td>Date</td><td class="center">✓</td><td>Date de la facture (pré-remplie à aujourd'hui)</td></tr>
  <tr><td>Date d'échéance</td><td class="center">—</td><td>Limite de paiement (doit être ≥ date de facture)</td></tr>
</table>

<h3>Étape 3 — Client</h3>
<p>Sélectionnez le client dans la liste déroulante. Si le client n'existe pas, cliquez sur <strong>"Nouveau client"</strong> (s'ouvre dans un nouvel onglet), créez-le, puis revenez et rechargez la page.</p>

<h3>Étape 4 — Lignes de produits/services</h3>
<ol class="step-list">
  <li>Sélectionnez un <strong>produit</strong> dans la liste → le prix unitaire se remplit automatiquement.</li>
  <li>Modifiez la <strong>quantité</strong> (minimum 1).</li>
  <li>Ajustez le <strong>prix unitaire</strong> si nécessaire.</li>
  <li>Le <strong>total de la ligne</strong> se calcule automatiquement.</li>
  <li>Ajoutez une <strong>description</strong> optionnelle pour préciser la ligne.</li>
  <li>Cliquez sur <strong>"+ Ajouter une ligne"</strong> pour ajouter d'autres articles.</li>
  <li>Cliquez sur <strong>✕</strong> pour supprimer une ligne.</li>
</ol>

<h3>Étape 5 — Récapitulatif (colonne droite)</h3>
<p>Le panneau de droite se met à jour pendant la saisie :</p>
<table>
  <tr><th>Champ</th><th>Description</th></tr>
  <tr><td>Sous-total HT</td><td>Somme de toutes les lignes</td></tr>
  <tr><td>TVA (%)</td><td>Taux de TVA — modifiable (défaut 18%)</td></tr>
  <tr><td>Remise globale</td><td>Montant en FCFA déduit du total HT, avant la TVA</td></tr>
  <tr><td><strong>Total TTC</strong></td><td><strong>Montant final à payer</strong></td></tr>
</table>

<h3>Étape 6 — Notes (optionnel)</h3>
<ul>
  <li><strong>Notes</strong> : message visible sur la facture (ex : "Merci pour votre confiance")</li>
  <li><strong>Conditions de paiement</strong> : modalités de règlement (ex : "Paiement à 30 jours")</li>
</ul>

<h3>Étape 7 — Enregistrer</h3>
<p>Cliquez sur <strong>"Créer la facture"</strong>. La facture est créée au statut <span class="badge badge-gray">Brouillon</span> et reçoit un numéro automatique :</p>
<table>
  <tr><th>Type</th><th>Format du numéro</th><th>Exemple</th></tr>
  <tr><td>Facture de vente</td><td>FAC-YYYY-NNNN</td><td>FAC-2026-0001</td></tr>
  <tr><td>Proforma</td><td>PRO-YYYY-NNNN</td><td>PRO-2026-0001</td></tr>
  <tr><td>Bordereau</td><td>BL-YYYY-NNNN</td><td>BL-2026-0001</td></tr>
</table>

<h2>6.3 Cycle de vie d'une facture</h2>
<pre>
  [BROUILLON] ──► [ENVOYÉE] ──► [PAYÉE]
        │                │
        └────────────────┴──► [ANNULÉE]
</pre>
<table>
  <tr><th>Statut</th><th>Couleur</th><th>Signification</th><th>Actions possibles</th></tr>
  <tr><td><span class="badge badge-gray">Brouillon</span></td><td>Gris</td><td>En cours de préparation</td><td>Modifier, Envoyer, Payer, Annuler, Supprimer</td></tr>
  <tr><td><span class="badge badge-blue">Envoyée</span></td><td>Bleu</td><td>Transmise au client</td><td>Marquer Payée, Annuler, Dupliquer</td></tr>
  <tr><td><span class="badge badge-green">Payée</span></td><td>Vert</td><td>Paiement confirmé</td><td>Dupliquer uniquement</td></tr>
  <tr><td><span class="badge badge-red">Annulée</span></td><td>Rouge</td><td>Facture annulée</td><td>Dupliquer uniquement</td></tr>
</table>
<div class="danger-box"><strong>Règle importante :</strong> Une facture dont le statut n'est plus "Brouillon" ne peut plus être modifiée ni supprimée. Payée et Annulée sont définitifs. Le passage à Envoyée ou Payée est refusé si le stock est insuffisant (sauf proforma).</div>

<h3>Changer le statut</h3>
<ol class="step-list">
  <li>Ouvrez la facture (page de détail).</li>
  <li>Dans le panneau de droite, rubrique <strong>"Changer le statut"</strong>.</li>
  <li>Cliquez sur le bouton du nouveau statut souhaité.</li>
</ol>

<h2>6.4 Télécharger en PDF</h2>
<ol class="step-list">
  <li>Ouvrez la facture concernée.</li>
  <li>Cliquez sur le bouton <strong>"PDF"</strong> (rouge) en haut de page.</li>
  <li>Le PDF se télécharge ou s'ouvre dans un nouvel onglet.</li>
</ol>

<h2>6.5 Dupliquer une facture</h2>
<p>Crée une copie identique en statut Brouillon avec un nouveau numéro et la date d'aujourd'hui.</p>
<ol class="step-list">
  <li>Ouvrez la facture source.</li>
  <li>Cliquez sur <strong>"Dupliquer"</strong>.</li>
  <li>Confirmez dans la fenêtre de confirmation.</li>
  <li>Vous êtes redirigé vers la nouvelle facture en brouillon.</li>
</ol>

<h2>6.6 Modifier une facture</h2>
<div class="info-box">Possible uniquement pour les factures au statut <strong>Brouillon</strong>.</div>
<ol class="step-list">
  <li>Ouvrez la facture.</li>
  <li>Cliquez sur <strong>"Modifier"</strong> (bouton orange).</li>
  <li>Effectuez les modifications souhaitées.</li>
  <li>Cliquez sur <strong>"Mettre à jour"</strong>.</li>
</ol>

<h2>6.7 Supprimer une facture</h2>
<div class="danger-box">Possible uniquement pour les factures au statut <strong>Brouillon</strong>. Action <strong>irréversible</strong>.</div>
<ol class="step-list">
  <li>Ouvrez la facture concernée.</li>
  <li>Dans le panneau droit, cliquez sur <strong>"Supprimer la facture"</strong> (zone dangereuse).</li>
  <li>Confirmez dans la fenêtre de confirmation.</li>
</ol>

{{-- ═══════════════════════════════════════════════════════
     7. GESTION DES CLIENTS
═══════════════════════════════════════════════════════ --}}
<h1>7. Gestion des clients</h1>

<h2>7.1 Liste des clients</h2>
<p>Cliquez sur <strong>"Clients"</strong> dans la sidebar. Filtres disponibles : recherche (nom, prénom, code, email, téléphone), ville, tri sur toutes les colonnes, pagination.</p>

<h2>7.2 Ajouter un client</h2>
<ol class="step-list">
  <li>Cliquez sur <strong>"+ Nouveau client"</strong>.</li>
  <li>Remplissez le formulaire ci-dessous.</li>
  <li>Cliquez sur <strong>"Enregistrer"</strong>.</li>
</ol>
<table>
  <tr><th>Champ</th><th>Obligatoire</th><th>Description</th></tr>
  <tr><td>Nom</td><td class="center">✓</td><td>Nom de famille ou raison sociale</td></tr>
  <tr><td>Prénom</td><td class="center">—</td><td>Prénom (pour les particuliers)</td></tr>
  <tr><td>Téléphone</td><td class="center">—</td><td>Numéro de contact</td></tr>
  <tr><td>Email</td><td class="center">—</td><td>Adresse e-mail du client</td></tr>
  <tr><td>Adresse</td><td class="center">—</td><td>Adresse physique complète</td></tr>
  <tr><td>Ville</td><td class="center">—</td><td>Ville du client</td></tr>
</table>
<p>Le <strong>code client</strong> est généré automatiquement : <code>CLI-0001</code>, <code>CLI-0002</code>…</p>

<h2>7.3 Fiche client</h2>
<p>Cliquez sur le nom d'un client. La fiche affiche ses informations complètes et l'<strong>historique de toutes ses factures</strong>.</p>

<h2>7.4 Modifier / Supprimer</h2>
<p>Utilisez les icônes <strong>crayon (modifier)</strong> et <strong>poubelle (supprimer)</strong> à droite de chaque ligne dans la liste.</p>
<div class="danger-box"><strong>Attention :</strong> La suppression d'un client est irréversible. Un client qui a des factures ne peut pas être supprimé.</div>

{{-- ═══════════════════════════════════════════════════════
     8. GESTION DES PRODUITS & SERVICES
═══════════════════════════════════════════════════════ --}}
<h1>8. Gestion des produits &amp; services</h1>

<h2>8.1 Liste des produits</h2>
<p>Cliquez sur <strong>"Produits"</strong> dans la sidebar. Filtres : recherche, unité, niveau de stock (Rupture / Faible / Disponible), tri sur toutes les colonnes.</p>

<h2>8.2 Ajouter un produit</h2>
<ol class="step-list">
  <li>Cliquez sur <strong>"+ Nouveau produit"</strong>.</li>
  <li>Remplissez le formulaire.</li>
  <li>Cliquez sur <strong>"Enregistrer"</strong>.</li>
</ol>
<table>
  <tr><th>Champ</th><th>Obligatoire</th><th>Description</th></tr>
  <tr><td>Désignation</td><td class="center">✓</td><td>Nom du produit ou de la prestation</td></tr>
  <tr><td>Description</td><td class="center">—</td><td>Détails (apparaîtront sur la facture)</td></tr>
  <tr><td>Prix unitaire (FCFA)</td><td class="center">✓</td><td>Prix de vente unitaire HT</td></tr>
  <tr><td>Unité</td><td class="center">—</td><td>pièce / kit / rame / lot / forfait / heure / session (défaut : pièce)</td></tr>
  <tr><td>Stock</td><td class="center">—</td><td>Quantité disponible (laissez 0 pour les services)</td></tr>
</table>
<div class="info-box">Pour les <strong>prestations et services</strong> (maintenance, consultation) : laissez le stock à 0 et choisissez l'unité "forfait", "heure" ou "session".</div>
<p>Le <strong>code produit</strong> est généré automatiquement : <code>PRD-0001</code>, <code>PRD-0002</code>…</p>

<h2>8.3 Indicateurs de stock</h2>
<table>
  <tr><th>Niveau</th><th>Condition</th><th>Filtre rapide</th></tr>
  <tr><td><span class="badge badge-red">Rupture</span></td><td>Stock = 0</td><td>Filtre "Rupture"</td></tr>
  <tr><td><span class="badge badge-orange">Faible</span></td><td>Stock entre 1 et 5</td><td>Filtre "Faible"</td></tr>
  <tr><td><span class="badge badge-green">Disponible</span></td><td>Stock &gt; 5</td><td>Filtre "Disponible"</td></tr>
</table>

{{-- ═══════════════════════════════════════════════════════
     9. NOTIFICATIONS
═══════════════════════════════════════════════════════ --}}
<h1>9. Notifications</h1>

<h2>9.1 Accéder aux notifications</h2>
<p>Cliquez sur l'icône <strong>cloche 🔔</strong> dans la topbar. Un panneau déroulant affiche les <strong>8 dernières notifications</strong>.</p>

<h2>9.2 Actions disponibles</h2>
<table>
  <tr><th>Action</th><th>Description</th></tr>
  <tr><td>Cliquer une notification</td><td>Marque comme lue et redirige vers la facture concernée</td></tr>
  <tr><td>"Tout marquer lu"</td><td>Marque toutes les notifications comme lues en un clic</td></tr>
  <tr><td>"Voir toutes les notifications"</td><td>Accède à la page complète de l'historique des notifications</td></tr>
</table>

<h2>9.3 Badge de compteur</h2>
<p>Le chiffre vert sur la cloche indique le nombre de notifications non lues. Il disparaît quand toutes sont lues.</p>

{{-- ═══════════════════════════════════════════════════════
     10. ADMINISTRATION
═══════════════════════════════════════════════════════ --}}
<h1>10. Administration <small style="font-size:11pt;color:#6b8c6b;">(Admin uniquement)</small></h1>

<h2>10.1 Gestion des utilisateurs</h2>
<p><strong>Accès :</strong> Sidebar → Utilisateurs</p>

<h3>Créer un utilisateur</h3>
<ol class="step-list">
  <li>Cliquez sur <strong>"+ Nouvel utilisateur"</strong>.</li>
  <li>Remplissez : nom complet, e-mail, rôle (Admin / Gestionnaire / Lecteur), mot de passe.</li>
  <li>Cliquez sur <strong>"Créer"</strong>.</li>
</ol>

<h3>Modifier un utilisateur</h3>
<ol class="step-list">
  <li>Cliquez sur l'icône <strong>crayon</strong> à droite de l'utilisateur.</li>
  <li>Modifiez les informations (le mot de passe est optionnel lors de la modification).</li>
  <li>Cliquez sur <strong>"Mettre à jour"</strong>.</li>
</ol>
<div class="warning-box"><strong>Règle de sécurité :</strong> Vous ne pouvez pas modifier votre propre rôle pour éviter de vous verrouiller accidentellement hors du système.</div>

<h3>Supprimer un utilisateur</h3>
<p>Cliquez sur l'icône <strong>poubelle</strong> et confirmez. Vous ne pouvez pas supprimer votre propre compte ici, ni un utilisateur qui a créé des factures.</p>

<h2>10.2 Gestion des rôles &amp; permissions</h2>
<p><strong>Accès :</strong> Sidebar → Rôles &amp; Permissions</p>
<p>La page affiche une carte par rôle avec ses permissions, et une matrice comparative.</p>

<h3>Les 3 rôles système (non modifiables)</h3>
<table>
  <tr><th>Rôle</th><th>Profil type</th><th>Responsabilité</th><th>Restrictions</th></tr>
  <tr>
    <td><span class="badge badge-red">Administrateur</span></td>
    <td>Responsable IT / Dirigeant</td>
    <td>Accès total : configure l'application, crée les utilisateurs, attribue les rôles, consulte l'historique et accède à toutes les fonctionnalités.</td>
    <td>Aucune</td>
  </tr>
  <tr>
    <td><span class="badge badge-orange">Gestionnaire</span></td>
    <td>Commercial / Comptable / Assistant de gestion</td>
    <td>Gère les opérations commerciales quotidiennes : crée et modifie les factures, les clients, les produits. Suit le cycle de vie des factures (brouillon → envoyée → payée).</td>
    <td>Ne peut pas supprimer, ni accéder à l'administration (utilisateurs, rôles, historique).</td>
  </tr>
  <tr>
    <td><span class="badge badge-gray">Lecteur</span></td>
    <td>Auditeur / Associé / Dirigeant observateur</td>
    <td>Consultation et export uniquement. Voit toutes les données commerciales, télécharge les PDF, mais ne modifie rien.</td>
    <td>Ne peut ni créer, ni modifier, ni supprimer quoi que ce soit. Pas d'accès à l'administration.</td>
  </tr>
</table>
<div class="info-box">Ces 3 rôles sont protégés : ils ne peuvent pas être renommés ni supprimés. Pour attribuer un rôle : Administration → Utilisateurs → Modifier l'utilisateur → choisir le rôle → Enregistrer.</div>

<h3>Tableau complet des permissions</h3>
<table>
  <tr><th>Groupe</th><th>Permission</th><th>Description</th></tr>
  <tr><td>Tableau de bord</td><td><code>voir-dashboard</code></td><td>Accès au tableau de bord</td></tr>
  <tr><td rowspan="5">Factures</td><td><code>voir-factures</code></td><td>Consulter les factures</td></tr>
  <tr><td><code>creer-factures</code></td><td>Créer de nouvelles factures</td></tr>
  <tr><td><code>modifier-factures</code></td><td>Modifier et changer le statut</td></tr>
  <tr><td><code>supprimer-factures</code></td><td>Supprimer les brouillons</td></tr>
  <tr><td><code>exporter-factures</code></td><td>Télécharger en PDF</td></tr>
  <tr><td rowspan="4">Clients</td><td><code>voir-clients</code></td><td>Consulter la liste</td></tr>
  <tr><td><code>creer-clients</code></td><td>Ajouter des clients</td></tr>
  <tr><td><code>modifier-clients</code></td><td>Modifier les fiches</td></tr>
  <tr><td><code>supprimer-clients</code></td><td>Supprimer des clients</td></tr>
  <tr><td rowspan="4">Produits</td><td><code>voir-produits</code></td><td>Consulter le catalogue</td></tr>
  <tr><td><code>creer-produits</code></td><td>Ajouter des produits</td></tr>
  <tr><td><code>modifier-produits</code></td><td>Modifier les produits</td></tr>
  <tr><td><code>supprimer-produits</code></td><td>Supprimer des produits</td></tr>
  <tr><td>Rapports</td><td><code>voir-rapports</code></td><td>Réservée : aucun écran de rapports</td></tr>
  <tr><td rowspan="4">Administration</td><td><code>gerer-utilisateurs</code></td><td>Gérer les comptes</td></tr>
  <tr><td><code>gerer-roles</code></td><td>Gérer les rôles</td></tr>
  <tr><td><code>voir-historique</code></td><td>Consulter le journal</td></tr>
  <tr><td><code>gerer-parametres</code></td><td>Modifier les paramètres</td></tr>
</table>

<h2>10.3 Historique des activités</h2>
<p><strong>Accès :</strong> Sidebar → Historique</p>
<p>Journal de <strong>toutes les actions</strong> effectuées dans l'application : créations, modifications, suppressions. Chaque entrée indique qui a fait quoi et quand.</p>

{{-- ═══════════════════════════════════════════════════════
     11. MON PROFIL
═══════════════════════════════════════════════════════ --}}
<h1>11. Mon profil</h1>
<p><strong>Accès :</strong> Topbar → votre nom → "Mon profil"</p>

<table>
  <tr><th>Onglet</th><th>Action</th></tr>
  <tr><td>Informations du profil</td><td>Modifier votre nom et/ou e-mail</td></tr>
  <tr><td>Mettre à jour le mot de passe</td><td>Changer votre mot de passe (8 caractères minimum)</td></tr>
  <tr><td>Supprimer le compte</td><td>Supprimer votre compte (refusé si vous avez créé des factures)</td></tr>
</table>

{{-- ═══════════════════════════════════════════════════════
     12. PWA
═══════════════════════════════════════════════════════ --}}
<h1>12. Installer l'application (PWA)</h1>

<h2>12.1 Sur Android (Chrome ou Edge)</h2>
<ol class="step-list">
  <li>Ouvrez l'application dans Chrome ou Edge.</li>
  <li>Une bannière <strong>"Installer FactuPro Démo"</strong> apparaît en bas → appuyez sur <strong>"Installer"</strong>.</li>
  <li>L'icône apparaît sur votre écran d'accueil.</li>
</ol>
<p>Ou manuellement : menu ⋮ → <strong>"Ajouter à l'écran d'accueil"</strong>.</p>

<h2>12.2 Sur iPhone / iPad (Safari uniquement)</h2>
<ol class="step-list">
  <li>Ouvrez l'application dans <strong>Safari</strong> (obligatoire).</li>
  <li>Appuyez sur le bouton <strong>Partager</strong> (carré avec flèche).</li>
  <li>Faites défiler et appuyez sur <strong>"Sur l'écran d'accueil"</strong>.</li>
  <li>Confirmez avec <strong>"Ajouter"</strong>.</li>
</ol>

<h2>12.3 Sur Desktop (Chrome ou Edge)</h2>
<ol class="step-list">
  <li>Dans la barre d'adresse, cliquez sur l'icône d'installation.</li>
  <li>Cliquez sur <strong>"Installer"</strong>.</li>
  <li>L'application s'ouvre dans sa propre fenêtre.</li>
</ol>

<h2>12.4 Raccourcis d'application</h2>
<p>Maintenez appuyé l'icône de l'app pour accéder aux raccourcis : Nouvelle Facture, Tableau de bord, Clients.</p>

{{-- ═══════════════════════════════════════════════════════
     13. WORKFLOW OPTIMAL
═══════════════════════════════════════════════════════ --}}
<h1>13. Workflow optimal recommandé</h1>

<h2>Étape 1 — Configuration initiale <small>(à faire une seule fois)</small></h2>
<ol class="step-list">
  <li>Connexion avec le compte <strong>Admin</strong>.</li>
  <li>Aller dans <strong>Mon profil</strong> → changer le mot de passe Admin.</li>
  <li>Aller dans <strong>Utilisateurs</strong> → créer les comptes pour les gestionnaires et lecteurs.</li>
  <li>Aller dans <strong>Rôles &amp; Permissions</strong> → vérifier la matrice des droits.</li>
</ol>

<h2>Étape 2 — Alimenter le catalogue <small>(avant de facturer)</small></h2>
<ol class="step-list">
  <li>Aller dans <strong>Produits</strong> → ajouter tous les produits et services avec leurs prix.</li>
  <li>Aller dans <strong>Clients</strong> → enregistrer les clients (nom, email, téléphone, adresse).</li>
</ol>

<h2>Étape 3 — Cycle de traitement d'une facture</h2>
<table>
  <tr><th>#</th><th>Action</th><th>Résultat</th></tr>
  <tr><td>1</td><td>Créer la facture</td><td>Statut : <span class="badge badge-gray">Brouillon</span></td></tr>
  <tr><td>2</td><td>Vérifier l'aperçu (lignes, calculs, client)</td><td>—</td></tr>
  <tr><td>3</td><td>Marquer "Envoyée" après vérification</td><td>Statut : <span class="badge badge-blue">Envoyée</span></td></tr>
  <tr><td>4</td><td>Télécharger le PDF et l'envoyer au client</td><td>Fichier .pdf généré</td></tr>
  <tr><td>5</td><td>À réception du paiement, marquer "Payée"</td><td>Statut : <span class="badge badge-green">Payée</span></td></tr>
</table>

<h2>Étape 4 — Suivi régulier</h2>
<ul>
  <li>Consulter le <strong>Tableau de bord</strong> pour surveiller les factures en cours et le chiffre d'affaires.</li>
  <li>Filtrer la liste des factures par statut <strong>"Envoyée"</strong> pour voir les impayés.</li>
  <li>Consulter l'<strong>Historique</strong> en cas de problème (Admin).</li>
</ul>

<h2>Bonnes pratiques</h2>
<table>
  <tr><th>Pratique</th><th>Pourquoi</th></tr>
  <tr><td>Toujours créer en Brouillon d'abord</td><td>Permet de vérifier avant d'envoyer</td></tr>
  <tr><td>Passer en Envoyée après validation uniquement</td><td>Ce statut bloque les modifications</td></tr>
  <tr><td>Utiliser la duplication pour les factures récurrentes</td><td>Gain de temps, cohérence des données</td></tr>
  <tr><td>Mettre à jour le statut dès paiement reçu</td><td>Tableau de bord toujours fidèle à la réalité</td></tr>
  <tr><td>Renseigner l'email du client</td><td>Utile pour retrouver rapidement un client</td></tr>
  <tr><td>Nommer clairement les produits</td><td>Apparaissent tels quels sur les factures</td></tr>
</table>

{{-- ═══════════════════════════════════════════════════════
     14. DROITS PAR RÔLE
═══════════════════════════════════════════════════════ --}}
<h1>14. Rôles & Droits d'accès — Référence complète</h1>

<h2>14.1 Description des rôles</h2>

<table>
  <tr><th>Rôle</th><th>Qui ?</th><th>But dans l'application</th></tr>
  <tr>
    <td><span class="badge badge-red">Administrateur</span></td>
    <td>Responsable IT, dirigeant</td>
    <td>Configure et administre l'application dans son intégralité. Crée les comptes, attribue les rôles, consulte l'historique et les paramètres. C'est le seul rôle avec un accès total sans restriction.</td>
  </tr>
  <tr>
    <td><span class="badge badge-orange">Gestionnaire</span></td>
    <td>Commercial, comptable, assistant</td>
    <td>Gère les opérations commerciales au quotidien : création et suivi des factures, gestion des clients et du catalogue produits. Peut faire passer les factures de brouillon à envoyée et payée. Ne peut jamais supprimer ni accéder aux paramètres système.</td>
  </tr>
  <tr>
    <td><span class="badge badge-gray">Lecteur</span></td>
    <td>Auditeur, associé, observateur</td>
    <td>Consultation et export uniquement. Dispose d'une vue en lecture seule sur toutes les données commerciales et peut exporter les factures en PDF. Ne peut modifier, créer ou supprimer aucune donnée.</td>
  </tr>
</table>

<h2>14.2 Matrice complète des droits</h2>

<table>
  <tr>
    <th>Action</th>
    <th class="center"><span class="badge badge-red">Admin</span></th>
    <th class="center"><span class="badge badge-orange">Gestionnaire</span></th>
    <th class="center"><span class="badge badge-gray">Lecteur</span></th>
  </tr>
  <tr><td colspan="4" style="background:#f0fdf4;font-weight:700;font-size:9.5pt;color:#166534;padding:5pt 10pt;">TABLEAU DE BORD</td></tr>
  <tr><td>Voir le tableau de bord</td><td class="center">✅</td><td class="center">✅</td><td class="center">✅</td></tr>
  <tr><td colspan="4" style="background:#f0fdf4;font-weight:700;font-size:9.5pt;color:#166534;padding:5pt 10pt;">FACTURES</td></tr>
  <tr><td>Voir la liste des factures</td><td class="center">✅</td><td class="center">✅</td><td class="center">✅</td></tr>
  <tr><td>Créer une facture</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Modifier une facture</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Changer le statut</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Supprimer une facture</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
  <tr><td>Télécharger PDF</td><td class="center">✅</td><td class="center">✅</td><td class="center">✅</td></tr>
  <tr><td>Dupliquer une facture</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td colspan="4" style="background:#f0fdf4;font-weight:700;font-size:9.5pt;color:#166534;padding:5pt 10pt;">CLIENTS</td></tr>
  <tr><td>Voir les clients</td><td class="center">✅</td><td class="center">✅</td><td class="center">✅</td></tr>
  <tr><td>Ajouter un client</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Modifier un client</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Supprimer un client</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
  <tr><td colspan="4" style="background:#f0fdf4;font-weight:700;font-size:9.5pt;color:#166534;padding:5pt 10pt;">PRODUITS</td></tr>
  <tr><td>Voir les produits</td><td class="center">✅</td><td class="center">✅</td><td class="center">✅</td></tr>
  <tr><td>Ajouter un produit</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Modifier un produit</td><td class="center">✅</td><td class="center">✅</td><td class="center">✗</td></tr>
  <tr><td>Supprimer un produit</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
  <tr><td colspan="4" style="background:#f0fdf4;font-weight:700;font-size:9.5pt;color:#166534;padding:5pt 10pt;">ADMINISTRATION</td></tr>
  <tr><td>Gérer les utilisateurs</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
  <tr><td>Gérer les rôles</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
  <tr><td>Voir l'historique</td><td class="center">✅</td><td class="center">✗</td><td class="center">✗</td></tr>
</table>

{{-- ═══════════════════════════════════════════════════════
     15. RÉSOLUTION DES PROBLÈMES
═══════════════════════════════════════════════════════ --}}
<h1>15. Résolution des problèmes courants</h1>

<h2>"403 — Accès non autorisé"</h2>
<p><strong>Cause :</strong> Votre rôle ne possède pas la permission nécessaire.</p>
<p><strong>Solution :</strong> Contactez l'administrateur pour vérifier vos droits dans Rôles &amp; Permissions → Matrice.</p>

<h2>"Je ne vois pas le bouton Modifier / Supprimer"</h2>
<p><strong>Cause 1 :</strong> La facture n'est plus en statut Brouillon.</p>
<p><strong>Solution :</strong> Dupliquez la facture, modifiez la copie et annulez l'originale si nécessaire.</p>
<p><strong>Cause 2 :</strong> Votre rôle n'a pas les permissions <code>modifier-factures</code> ou <code>supprimer-factures</code>.</p>

<h2>"Le client n'apparaît pas dans le formulaire de facture"</h2>
<p><strong>Cause :</strong> Le client n'a pas encore été créé.</p>
<p><strong>Solution :</strong> Cliquez sur "Nouveau client" dans le formulaire, créez-le dans l'onglet qui s'ouvre, puis rechargez la page de facture (F5).</p>

<h2>"Le prix ne se remplit pas automatiquement"</h2>
<p><strong>Cause :</strong> Le produit sélectionné n'a pas de prix unitaire renseigné.</p>
<p><strong>Solution :</strong> Allez dans Produits → Modifier le produit → Ajoutez le prix unitaire.</p>

<h2>"La liste des permissions est vide"</h2>
<p><strong>Cause :</strong> Le seeder de permissions n'a pas été exécuté.</p>
<p><strong>Solution (administrateur système) :</strong></p>
<pre>php artisan db:seed --class=RolesPermissionsSeeder
php artisan permission:cache-reset</pre>

<h2>"La page PDF ne s'ouvre pas"</h2>
<p><strong>Cause :</strong> Le navigateur bloque les pop-ups.</p>
<p><strong>Solution :</strong> Autorisez les pop-ups pour ce site dans les paramètres de votre navigateur.</p>

<hr class="divider">
<div class="doc-footer">
  Manuel Utilisateur — FactuPro Démo Gestion des Factures v1.0<br>
  Généré le {{ now()->format('d/m/Y à H:i') }} · Tous droits réservés © {{ now()->year }} FactuPro Démo
</div>

</div>
</body>
</html>
