@extends('layouts.app')
@section('title', 'Manuel Utilisateur')
@section('breadcrumb', 'Manuel Utilisateur')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-book"></i></span>
        Manuel Utilisateur
    </h1>
    <a href="{{ route('manuel.download') }}" class="btn-green">
        <i class="bi bi-file-word"></i> Télécharger Word (.doc)
    </a>
</div>

{{-- Intro card --}}
<div class="card mb-4" style="background:linear-gradient(135deg,var(--green-50) 0%,#fff 100%);border-color:var(--green-200);">
    <div class="card-body p-4 d-flex align-items-center gap-4">
        <div style="width:60px;height:60px;border-radius:14px;background:var(--green-600);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.6rem;flex-shrink:0;">
            <i class="bi bi-book-half"></i>
        </div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:1.05rem;color:#0a1f0a;margin-bottom:4px;">
                FactuPro Démo — Guide complet d'utilisation
            </div>
            <div style="font-size:.85rem;color:#6b8c6b;line-height:1.5;">
                Ce manuel explique toutes les fonctionnalités de l'application, de la connexion jusqu'au suivi du statut des factures.
                Téléchargez-le en format Word pour le conserver hors-ligne ou l'imprimer.
            </div>
        </div>
        <a href="{{ route('manuel.download') }}"
           class="btn-green flex-shrink-0 d-none d-md-inline-flex"
           style="padding:12px 20px;font-size:.9rem;">
            <i class="bi bi-download me-2"></i>Télécharger
        </a>
    </div>
</div>

{{-- Table des matières --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card h-100" style="position:sticky;top:80px;">
            <div class="card-header card-header-green">
                <i class="bi bi-list-ul me-2" style="color:var(--green-600);"></i>
                Table des matières
            </div>
            <div class="card-body p-0">
                @php
                $sections = [
                    ['num'=>'1',  'title'=>'Introduction',                      'icon'=>'bi-info-circle'],
                    ['num'=>'2',  'title'=>'Accès à l\'application',            'icon'=>'bi-globe'],
                    ['num'=>'3',  'title'=>'Connexion et déconnexion',          'icon'=>'bi-box-arrow-in-right'],
                    ['num'=>'4',  'title'=>'Interface générale',                'icon'=>'bi-layout-sidebar'],
                    ['num'=>'5',  'title'=>'Tableau de bord',                   'icon'=>'bi-speedometer2'],
                    ['num'=>'6',  'title'=>'Gestion des factures',              'icon'=>'bi-receipt'],
                    ['num'=>'7',  'title'=>'Gestion des clients',               'icon'=>'bi-people'],
                    ['num'=>'8',  'title'=>'Produits & services',               'icon'=>'bi-box-seam'],
                    ['num'=>'9',  'title'=>'Notifications',                     'icon'=>'bi-bell'],
                    ['num'=>'10', 'title'=>'Administration',                    'icon'=>'bi-shield-lock'],
                    ['num'=>'11', 'title'=>'Mon profil',                        'icon'=>'bi-person-gear'],
                    ['num'=>'12', 'title'=>'Installer l\'app (PWA)',            'icon'=>'bi-phone'],
                    ['num'=>'13', 'title'=>'Workflow optimal',                  'icon'=>'bi-diagram-3'],
                    ['num'=>'14', 'title'=>'Droits par rôle',                   'icon'=>'bi-table'],
                    ['num'=>'15', 'title'=>'Résolution des problèmes',          'icon'=>'bi-tools'],
                ];
                @endphp
                @foreach($sections as $s)
                <a href="#section-{{ $s['num'] }}"
                   class="d-flex align-items-center gap-3 px-4 py-2 text-decoration-none border-bottom"
                   style="color:#1a2e1a;font-size:.83rem;transition:background .15s;"
                   onmouseover="this.style.background='var(--green-50)'"
                   onmouseout="this.style.background='transparent'">
                    <span style="width:22px;height:22px;border-radius:5px;background:var(--green-100);color:var(--green-700);
                                 display:flex;align-items:center;justify-content:center;font-size:.7rem;flex-shrink:0;font-weight:700;">
                        {{ $s['num'] }}
                    </span>
                    <i class="bi {{ $s['icon'] }}" style="color:var(--green-600);font-size:.85rem;flex-shrink:0;"></i>
                    <span>{{ $s['title'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-8">

        {{-- 1. Introduction --}}
        <div id="section-1" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-info-circle" style="color:var(--green-600);"></i>
                <strong>1.</strong> Introduction
            </div>
            <div class="card-body p-4" style="font-size:.875rem;line-height:1.7;">
                <p>L'application <strong>FactuPro Démo</strong> permet de :</p>
                <ul>
                    <li>Créer et gérer des <strong>factures de vente</strong>, <strong>proformas</strong> et <strong>bordereaux</strong></li>
                    <li>Gérer un <strong>catalogue de clients</strong> et de <strong>produits/services</strong></li>
                    <li>Suivre le cycle de vie : <em>Brouillon → Envoyée → Payée</em></li>
                    <li>Exporter en <strong>PDF</strong> et recevoir des <strong>notifications</strong></li>
                    <li>Être installée sur mobile/desktop comme une app native (<strong>PWA</strong>)</li>
                </ul>
            </div>
        </div>

        {{-- 2. Accès --}}
        <div id="section-2" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-globe" style="color:var(--green-600);"></i>
                <strong>2.</strong> Accès à l'application
            </div>
            <div class="card-body p-4" style="font-size:.875rem;">
                <p class="mb-3">Ouvrez votre navigateur et accédez à l'URL de l'application.</p>
                <table class="table table-hover mb-0">
                    <thead><tr><th>Nom</th><th>Email</th><th>Mot de passe</th><th>Rôle</th></tr></thead>
                    <tbody>
                        <tr><td>Admin Démo</td><td>admin@example.com</td><td><code>password</code></td><td><span class="badge" style="background:#fee2e2;color:#7f1d1d;">Admin</span></td></tr>
                        <tr><td>Gestionnaire</td><td>gestionnaire@example.com</td><td><code>password</code></td><td><span class="badge" style="background:#fef3c7;color:#92400e;">Gestionnaire</span></td></tr>
                        <tr><td>Lecteur</td><td>lecteur@example.com</td><td><code>password</code></td><td><span class="badge" style="background:#f3f4f6;color:#374151;">Lecteur</span></td></tr>
                    </tbody>
                </table>
                <div class="alert alert-warning mt-3 mb-0" style="background:#fffbeb;border-left:4px solid #d97706;border-radius:8px;font-size:.82rem;">
                    <i class="bi bi-exclamation-triangle me-2"></i>Changez les mots de passe dès la première connexion en production.
                </div>
            </div>
        </div>

        {{-- 3. Connexion --}}
        <div id="section-3" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-in-right" style="color:var(--green-600);"></i>
                <strong>3.</strong> Connexion et déconnexion
            </div>
            <div class="card-body p-4" style="font-size:.875rem;line-height:1.7;">
                <strong>Se connecter :</strong>
                <ol class="mt-2">
                    <li>Ouvrez l'application — la page de connexion s'affiche automatiquement</li>
                    <li>Saisissez votre <strong>e-mail</strong> et votre <strong>mot de passe</strong></li>
                    <li>Cochez "Se souvenir de moi" si besoin</li>
                    <li>Cliquez sur <strong>"Se connecter"</strong> → redirigé vers le tableau de bord</li>
                </ol>
                <strong>Se déconnecter :</strong>
                <ul class="mt-2">
                    <li><strong>Topbar</strong> : cliquez sur votre avatar → "Déconnexion"</li>
                    <li><strong>Sidebar</strong> : icône → (bas de la barre) à côté de votre nom</li>
                </ul>
            </div>
        </div>

        {{-- 6. Factures (section la plus importante) --}}
        <div id="section-4" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-layout-sidebar" style="color:var(--green-600);"></i>
                <strong>4 — 5.</strong> Interface & Tableau de bord
            </div>
            <div class="card-body p-4" style="font-size:.875rem;line-height:1.7;">
                <p><strong>4 zones :</strong> Sidebar (navigation), Topbar (notifications/profil), Contenu principal, Bottom Nav (mobile).</p>
                <p>Le <strong>Tableau de bord</strong> affiche : 4 cartes statistiques (total factures, payées, en cours, CA), barre de progression du taux de paiement, actions rapides et factures récentes.</p>
            </div>
        </div>

        <div id="section-6" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-receipt" style="color:var(--green-600);"></i>
                <strong>6.</strong> Gestion des factures
            </div>
            <div class="card-body p-4" style="font-size:.875rem;line-height:1.7;">

                <h6 style="color:var(--green-700);font-weight:700;margin-bottom:8px;">Créer une facture (7 étapes)</h6>
                <ol>
                    <li>Cliquer <strong>"+ Nouvelle facture"</strong></li>
                    <li>Choisir le <strong>type</strong> : Vente / Proforma / Bordereau + <strong>date</strong></li>
                    <li>Sélectionner le <strong>client</strong></li>
                    <li>Ajouter les <strong>lignes produits</strong> (produit → quantité → prix auto-rempli)</li>
                    <li>Ajuster la <strong>TVA</strong> (défaut 18%) et la <strong>remise</strong> en FCFA, déduite avant la TVA</li>
                    <li>Ajouter des <strong>notes</strong> optionnelles</li>
                    <li>Cliquer <strong>"Créer la facture"</strong> → statut Brouillon, numéro auto-généré</li>
                </ol>

                <h6 style="color:var(--green-700);font-weight:700;margin:16px 0 8px;">Cycle de vie des statuts</h6>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                    <span class="badge badge-brouillon" style="font-size:.8rem;padding:5px 12px;">Brouillon</span>
                    <i class="bi bi-arrow-right" style="color:var(--green-500);"></i>
                    <span class="badge badge-envoyee" style="font-size:.8rem;padding:5px 12px;">Envoyée</span>
                    <i class="bi bi-arrow-right" style="color:var(--green-500);"></i>
                    <span class="badge badge-payee" style="font-size:.8rem;padding:5px 12px;">Payée</span>
                    <span style="color:#9cad9c;margin:0 4px;">ou</span>
                    <span class="badge badge-annulee" style="font-size:.8rem;padding:5px 12px;">Annulée</span>
                </div>

                <div class="alert mb-3" style="background:#fff3cd;border-left:4px solid #d97706;border-radius:8px;font-size:.82rem;">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Une facture <strong>non-Brouillon</strong> ne peut plus être modifiée ni supprimée. Payée et Annulée sont définitifs.
                </div>

                <table class="table table-hover mb-0" style="font-size:.82rem;">
                    <thead><tr><th>Action</th><th>Comment</th></tr></thead>
                    <tbody>
                        <tr><td>Changer le statut</td><td>Page de détail → panneau droit "Changer le statut"</td></tr>
                        <tr><td>Télécharger PDF</td><td>Bouton <strong>PDF</strong> (rouge) en haut de la facture</td></tr>
                        <tr><td>Modifier</td><td>Bouton <strong>Modifier</strong> (brouillon uniquement)</td></tr>
                        <tr><td>Dupliquer</td><td>Bouton <strong>Dupliquer</strong> → crée une copie brouillon</td></tr>
                        <tr><td>Supprimer</td><td>"Zone dangereuse" (brouillon uniquement)</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 7-8. Clients & Produits --}}
        <div id="section-7" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-people" style="color:var(--green-600);"></i>
                <strong>7 — 8.</strong> Clients & Produits
            </div>
            <div class="card-body p-4" style="font-size:.875rem;line-height:1.7;">
                <p><strong>Clients :</strong> CRUD complet. Codes auto (<code>CLI-XXXX</code>). Fiche client avec historique de toutes ses factures. Filtres : recherche, ville, tri.</p>
                <p class="mb-0"><strong>Produits :</strong> CRUD complet. Codes auto (<code>PRD-XXXX</code>). Filtre stock : Rupture (0) / Faible (1–5) / Disponible (>5). Pour les services : laissez stock=0, unité="forfait", "heure" ou "session".</p>
            </div>
        </div>

        {{-- 13. Workflow --}}
        <div id="section-13" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-diagram-3" style="color:var(--green-600);"></i>
                <strong>13.</strong> Workflow optimal recommandé
            </div>
            <div class="card-body p-4" style="font-size:.875rem;">
                <div class="row g-3">
                    @php
                    $steps = [
                        ['num'=>'1','color'=>'#16a34a','title'=>'Configuration initiale','desc'=>'Connexion Admin → changer mot de passe → créer utilisateurs → vérifier rôles'],
                        ['num'=>'2','color'=>'#0891b2','title'=>'Alimenter le catalogue','desc'=>'Ajouter produits avec prix → Ajouter clients avec coordonnées'],
                        ['num'=>'3','color'=>'#d97706','title'=>'Créer la facture','desc'=>'Nouvelle facture → client → lignes → TVA → Créer (statut : Brouillon)'],
                        ['num'=>'4','color'=>'#7c3aed','title'=>'Valider & Envoyer','desc'=>'Vérifier l\'aperçu → Marquer "Envoyée" → Télécharger PDF → Envoyer au client'],
                        ['num'=>'5','color'=>'#14532d','title'=>'Encaisser','desc'=>'À réception du paiement → Marquer "Payée" → Tableau de bord mis à jour'],
                    ];
                    @endphp
                    @foreach($steps as $step)
                    <div class="col-12">
                        <div class="d-flex align-items-start gap-3">
                            <div style="width:32px;height:32px;border-radius:50%;background:{{ $step['color'] }};color:#fff;
                                        display:flex;align-items:center;justify-content:center;font-weight:800;
                                        font-size:.85rem;flex-shrink:0;margin-top:2px;">
                                {{ $step['num'] }}
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:.875rem;color:#0a1f0a;">{{ $step['title'] }}</div>
                                <div style="font-size:.8rem;color:#6b8c6b;line-height:1.5;">{{ $step['desc'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 14. Droits --}}
        <div id="section-14" class="card mb-4">
            <div class="card-header card-header-green d-flex align-items-center gap-2">
                <i class="bi bi-table" style="color:var(--green-600);"></i>
                <strong>14.</strong> Rôles & Droits d'accès
            </div>
            <div class="card-body p-4" style="font-size:.875rem;">

                {{-- Présentation des 3 rôles --}}
                <p class="mb-3" style="color:#374151;">L'application distingue <strong>3 rôles</strong> aux responsabilités bien précises. Chaque utilisateur se voit attribuer un seul rôle par l'administrateur.</p>

                <div class="row g-3 mb-4">
                    {{-- Admin --}}
                    <div class="col-md-4">
                        <div class="h-100 p-3" style="border:2px solid #fca5a5;border-radius:12px;background:#fff5f5;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span style="width:34px;height:34px;border-radius:9px;background:#dc2626;color:#fff;
                                             display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                                    <i class="bi bi-shield-fill-check"></i>
                                </span>
                                <div>
                                    <div style="font-weight:800;font-size:.95rem;color:#7f1d1d;">Administrateur</div>
                                    <div style="font-size:.68rem;color:#ef4444;">Accès total</div>
                                </div>
                            </div>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Qui ?</strong> Le responsable informatique ou le dirigeant de l'entreprise.
                            </p>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Son rôle :</strong> Configure l'application, crée et gère les comptes utilisateurs, attribue les rôles, consulte l'historique complet des actions, et accède à toutes les fonctionnalités sans restriction.
                            </p>
                            <div style="font-size:.74rem;font-weight:700;color:#dc2626;margin-bottom:4px;">Peut faire :</div>
                            @foreach(['Tout créer, modifier, supprimer','Gérer les utilisateurs','Gérer les rôles & permissions','Voir l\'historique système','Manuel utilisateur'] as $cap)
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.68rem;"></i>
                                <span style="font-size:.76rem;color:#374151;">{{ $cap }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Gestionnaire --}}
                    <div class="col-md-4">
                        <div class="h-100 p-3" style="border:2px solid #fde68a;border-radius:12px;background:#fffbeb;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span style="width:34px;height:34px;border-radius:9px;background:#d97706;color:#fff;
                                             display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                                    <i class="bi bi-person-fill-gear"></i>
                                </span>
                                <div>
                                    <div style="font-weight:800;font-size:.95rem;color:#92400e;">Gestionnaire</div>
                                    <div style="font-size:.68rem;color:#d97706;">Opérations commerciales</div>
                                </div>
                            </div>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Qui ?</strong> Le commercial, l'assistant de gestion ou le comptable.
                            </p>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Son rôle :</strong> Gère les opérations quotidiennes de facturation. Crée et modifie les factures, les clients et les produits. Suit le cycle de vie des factures (brouillon → envoyée → payée).
                            </p>
                            <div style="font-size:.74rem;font-weight:700;color:#16a34a;margin-bottom:4px;">Peut faire :</div>
                            @foreach(['Créer & modifier les factures','Changer le statut (envoi / paiement)','Créer & modifier les clients','Créer & modifier les produits','Exporter les factures en PDF'] as $cap)
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.68rem;"></i>
                                <span style="font-size:.76rem;color:#374151;">{{ $cap }}</span>
                            </div>
                            @endforeach
                            <div style="font-size:.74rem;font-weight:700;color:#dc2626;margin:6px 0 4px;">Ne peut pas :</div>
                            @foreach(['Supprimer quoi que ce soit','Accéder à l\'administration','Voir l\'historique système'] as $cap)
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-x-circle-fill" style="color:#dc2626;font-size:.68rem;"></i>
                                <span style="font-size:.76rem;color:#374151;">{{ $cap }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Lecteur --}}
                    <div class="col-md-4">
                        <div class="h-100 p-3" style="border:2px solid #e5e7eb;border-radius:12px;background:#f9fafb;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span style="width:34px;height:34px;border-radius:9px;background:#6b7280;color:#fff;
                                             display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                                    <i class="bi bi-eye-fill"></i>
                                </span>
                                <div>
                                    <div style="font-weight:800;font-size:.95rem;color:#374151;">Lecteur</div>
                                    <div style="font-size:.68rem;color:#6b7280;">Consultation uniquement</div>
                                </div>
                            </div>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Qui ?</strong> Un auditeur, un associé, un dirigeant qui consulte sans intervenir.
                            </p>
                            <p style="font-size:.79rem;color:#374151;line-height:1.55;margin-bottom:10px;">
                                <strong>Son rôle :</strong> Accède en lecture seule à toutes les données commerciales. Peut télécharger les factures en PDF pour les consulter ou les archiver. Ne peut modifier aucune donnée.
                            </p>
                            <div style="font-size:.74rem;font-weight:700;color:#16a34a;margin-bottom:4px;">Peut faire :</div>
                            @foreach(['Voir le tableau de bord','Consulter toutes les factures','Exporter les factures en PDF','Consulter les clients & produits'] as $cap)
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.68rem;"></i>
                                <span style="font-size:.76rem;color:#374151;">{{ $cap }}</span>
                            </div>
                            @endforeach
                            <div style="font-size:.74rem;font-weight:700;color:#dc2626;margin:6px 0 4px;">Ne peut pas :</div>
                            @foreach(['Créer / modifier / supprimer','Accéder à l\'administration'] as $cap)
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <i class="bi bi-x-circle-fill" style="color:#dc2626;font-size:.68rem;"></i>
                                <span style="font-size:.76rem;color:#374151;">{{ $cap }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Comment assigner un rôle --}}
                <div class="p-3 mb-4" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;">
                    <div style="font-weight:700;font-size:.82rem;color:#14532d;margin-bottom:6px;">
                        <i class="bi bi-info-circle me-1"></i> Comment attribuer un rôle ?
                    </div>
                    <ol style="font-size:.8rem;color:#374151;line-height:1.7;margin:0;padding-left:18px;">
                        <li>Connectez-vous en tant qu'<strong>Admin</strong></li>
                        <li>Allez dans <strong>Administration → Utilisateurs</strong></li>
                        <li>Cliquez sur <strong>Modifier</strong> pour l'utilisateur concerné</li>
                        <li>Sélectionnez le rôle dans la liste déroulante</li>
                        <li>Enregistrez — les droits sont actifs immédiatement</li>
                    </ol>
                </div>

                {{-- Tableau récapitulatif --}}
                <div style="font-weight:700;font-size:.85rem;color:#0a1f0a;margin-bottom:10px;">
                    <i class="bi bi-table me-1" style="color:var(--green-600);"></i>Matrice complète des droits
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.82rem;">
                    <thead>
                        <tr style="background:var(--green-50);">
                            <th style="border-bottom:2px solid var(--green-200);">Action</th>
                            <th class="text-center" style="border-bottom:2px solid var(--green-200);">
                                <span class="badge" style="background:#fee2e2;color:#7f1d1d;font-size:.75rem;">
                                    <i class="bi bi-shield-fill-check me-1"></i>Admin
                                </span>
                            </th>
                            <th class="text-center" style="border-bottom:2px solid var(--green-200);">
                                <span class="badge" style="background:#fef3c7;color:#92400e;font-size:.75rem;">
                                    <i class="bi bi-person-fill-gear me-1"></i>Gestionnaire
                                </span>
                            </th>
                            <th class="text-center" style="border-bottom:2px solid var(--green-200);">
                                <span class="badge" style="background:#f3f4f6;color:#374151;font-size:.75rem;">
                                    <i class="bi bi-eye-fill me-1"></i>Lecteur
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $rights = [
                            ['— TABLEAU DE BORD', null, null, null],
                            ['Voir tableau de bord',           true,  true,  true],
                            ['— FACTURES', null, null, null],
                            ['Voir les factures',              true,  true,  true],
                            ['Créer une facture',              true,  true,  false],
                            ['Modifier une facture',           true,  true,  false],
                            ['Changer le statut',              true,  true,  false],
                            ['Dupliquer une facture',          true,  true,  false],
                            ['Supprimer une facture',          true,  false, false],
                            ['Exporter en PDF',                true,  true,  true],
                            ['— CLIENTS', null, null, null],
                            ['Voir les clients',               true,  true,  true],
                            ['Créer un client',                true,  true,  false],
                            ['Modifier un client',             true,  true,  false],
                            ['Supprimer un client',            true,  false, false],
                            ['— PRODUITS', null, null, null],
                            ['Voir les produits',              true,  true,  true],
                            ['Créer un produit',               true,  true,  false],
                            ['Modifier un produit',            true,  true,  false],
                            ['Supprimer un produit',           true,  false, false],
                            ['— ADMINISTRATION', null, null, null],
                            ['Gérer les utilisateurs',         true,  false, false],
                            ['Gérer les rôles & permissions',  true,  false, false],
                            ['Voir l\'historique système',     true,  false, false],
                            ['Manuel utilisateur',             true,  false, false],
                        ];
                        @endphp
                        @foreach($rights as $r)
                            @if(is_null($r[1]))
                            <tr style="background:var(--green-50);">
                                <td colspan="4" style="font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:var(--green-700);padding:6px 12px;">
                                    {{ str_replace('— ', '', $r[0]) }}
                                </td>
                            </tr>
                            @else
                            <tr>
                                <td style="padding-left:20px;">{{ $r[0] }}</td>
                                <td class="text-center">{!! $r[1] ? '<i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.95rem;"></i>' : '<i class="bi bi-x-circle" style="color:#d1d5db;font-size:.95rem;"></i>' !!}</td>
                                <td class="text-center">{!! $r[2] ? '<i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.95rem;"></i>' : '<i class="bi bi-x-circle" style="color:#d1d5db;font-size:.95rem;"></i>' !!}</td>
                                <td class="text-center">{!! $r[3] ? '<i class="bi bi-check-circle-fill" style="color:#16a34a;font-size:.95rem;"></i>' : '<i class="bi bi-x-circle" style="color:#d1d5db;font-size:.95rem;"></i>' !!}</td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Download button bottom --}}
        <div class="card" style="background:linear-gradient(135deg,var(--green-600),var(--green-700));border:none;">
            <div class="card-body p-4 text-center text-white">
                <i class="bi bi-file-word" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.9;"></i>
                <div style="font-weight:700;font-size:1rem;margin-bottom:6px;">Télécharger le manuel complet</div>
                <div style="font-size:.83rem;opacity:.8;margin-bottom:16px;">
                    Toutes les 15 sections · Format Word (.doc) · Compatible Microsoft Word, LibreOffice, Google Docs
                </div>
                <a href="{{ route('manuel.download') }}"
                   class="btn btn-light fw-600"
                   style="color:var(--green-700);border-radius:8px;padding:10px 28px;">
                    <i class="bi bi-download me-2"></i>Télécharger Manuel_Utilisateur_FactuPro_Demo.doc
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
