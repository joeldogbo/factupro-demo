@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('breadcrumb', 'Tableau de bord')

@section('content')

{{-- Page header --}}
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-speedometer2"></i></span>
        Tableau de bord
    </h1>
    @can('creer-factures')
    <a href="{{ route('factures.create') }}" class="btn-green">
        <i class="bi bi-plus-lg"></i>Nouvelle facture
    </a>
    @endcan
</div>

{{-- ── STAT CARDS ────────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);">
            <div>
                <div class="stat-label">Total Factures</div>
                <div class="stat-value">{{ $total_factures }}</div>
                <div class="stat-sub">Toutes périodes</div>
            </div>
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #0891b2 0%, #22d3ee 100%);">
            <div>
                <div class="stat-label">Factures Payées</div>
                <div class="stat-value">{{ $factures_payees }}</div>
                @if($total_factures > 0)
                <div class="stat-sub">{{ round($factures_payees / $total_factures * 100) }}% du total</div>
                @endif
            </div>
            <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%);">
            <div>
                <div class="stat-label">En Cours</div>
                <div class="stat-value">{{ $factures_en_cours }}</div>
                <div class="stat-sub">À encaisser</div>
            </div>
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);">
            <div>
                <div class="stat-label">Chiffre d'Affaires</div>
                <div class="stat-value" style="font-size:1.2rem;">{{ number_format($chiffre_affaires / 1000, 0, ',', ' ') }}<small style="font-size:.6em;opacity:.8;margin-left:3px;">k FCFA</small></div>
                <div class="stat-sub">Factures payées</div>
            </div>
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
        </div>
    </div>
</div>

@if($total_factures > 0)
{{-- Barre de progression payées --}}
<div class="card mb-4" style="border:none;background:var(--green-50);border:1px solid var(--green-100);">
    <div class="card-body py-3 px-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size:.82rem;font-weight:600;color:var(--green-800);">Taux de paiement</span>
            <span style="font-size:.82rem;font-weight:700;color:var(--green-700);">{{ round($factures_payees / $total_factures * 100) }}%</span>
        </div>
        <div class="progress" style="height:8px;border-radius:99px;background:var(--green-200);">
            <div class="progress-bar" role="progressbar"
                 style="width:{{ round($factures_payees / $total_factures * 100) }}%;background:var(--green-600);border-radius:99px;">
            </div>
        </div>
        <div class="d-flex gap-4 mt-2">
            <span style="font-size:.72rem;color:var(--green-700);">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>{{ $factures_payees }} payées
            </span>
            <span style="font-size:.72rem;color:#d97706;">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>{{ $factures_en_cours }} en cours
            </span>
        </div>
    </div>
</div>
@endif

{{-- ── ACTIONS RAPIDES + STATS SECONDAIRES ──────────────────── --}}
<div class="row g-4 mb-4">
    {{-- Actions rapides --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header card-header-green">
                <i class="bi bi-lightning-charge me-2" style="color:var(--green-600);"></i>Actions rapides
            </div>
            <div class="card-body">
                @php $canCreate = auth()->user()->can('creer-factures') || auth()->user()->can('creer-clients') || auth()->user()->can('creer-produits'); @endphp
                @if($canCreate)
                <div class="row g-3">
                    @can('creer-factures')
                    <div class="col-sm-4">
                        <a href="{{ route('factures.create') }}" class="text-decoration-none d-block">
                            <div class="p-3 rounded-3 text-center h-100"
                                 style="background:var(--green-50);border:1.5px dashed var(--green-400);transition:all .2s;"
                                 onmouseover="this.style.background='var(--green-100)'"
                                 onmouseout="this.style.background='var(--green-50)'">
                                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center"
                                     style="width:44px;height:44px;border-radius:10px;background:var(--green-600);color:#fff;">
                                    <i class="bi bi-receipt fs-5"></i>
                                </div>
                                <div style="font-weight:600;font-size:.875rem;color:#1a2e1a;">Nouvelle Facture</div>
                                <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;">Vente · Proforma · Bordereau</div>
                            </div>
                        </a>
                    </div>
                    @endcan
                    @can('creer-clients')
                    <div class="col-sm-4">
                        <a href="{{ route('clients.create') }}" class="text-decoration-none d-block">
                            <div class="p-3 rounded-3 text-center h-100"
                                 style="background:#eff6ff;border:1.5px dashed #93c5fd;transition:all .2s;"
                                 onmouseover="this.style.background='#dbeafe'"
                                 onmouseout="this.style.background='#eff6ff'">
                                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center"
                                     style="width:44px;height:44px;border-radius:10px;background:#0891b2;color:#fff;">
                                    <i class="bi bi-person-plus fs-5"></i>
                                </div>
                                <div style="font-weight:600;font-size:.875rem;color:#1a2e1a;">Nouveau Client</div>
                                <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;">Fiche contact complète</div>
                            </div>
                        </a>
                    </div>
                    @endcan
                    @can('creer-produits')
                    <div class="col-sm-4">
                        <a href="{{ route('produits.create') }}" class="text-decoration-none d-block">
                            <div class="p-3 rounded-3 text-center h-100"
                                 style="background:#fffbeb;border:1.5px dashed #fcd34d;transition:all .2s;"
                                 onmouseover="this.style.background='#fef3c7'"
                                 onmouseout="this.style.background='#fffbeb'">
                                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center"
                                     style="width:44px;height:44px;border-radius:10px;background:#d97706;color:#fff;">
                                    <i class="bi bi-box-seam fs-5"></i>
                                </div>
                                <div style="font-weight:600;font-size:.875rem;color:#1a2e1a;">Nouveau Produit</div>
                                <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;">Produit ou prestation</div>
                            </div>
                        </a>
                    </div>
                    @endcan
                </div>
                @else
                <div class="py-4 text-center" style="color:#9cad9c;">
                    <i class="bi bi-eye" style="font-size:1.8rem;display:block;margin-bottom:8px;opacity:.5;"></i>
                    <div style="font-size:.83rem;">Mode lecture : vous pouvez consulter les données.</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats secondaires --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header card-header-green">
                <i class="bi bi-bar-chart me-2" style="color:var(--green-600);"></i>Aperçu
            </div>
            <div class="card-body py-3">
                @php
                    $stats = [
                        ['label' => 'Clients actifs',   'icon' => 'bi-people',    'val' => $total_clients,  'color' => '#0891b2'],
                        ['label' => 'Produits / Svcs',  'icon' => 'bi-box-seam',  'val' => $total_produits, 'color' => '#d97706'],
                        ['label' => 'Brouillons',        'icon' => 'bi-file-text', 'val' => $factures_brouillon, 'color' => '#6b7280'],
                        ['label' => 'Factures annulées', 'icon' => 'bi-x-circle',  'val' => $factures_annulees,   'color' => '#dc2626'],
                    ];
                @endphp
                @foreach($stats as $s)
                <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                     style="border-color:#f0f5f0!important;">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:30px;height:30px;border-radius:7px;background:{{ $s['color'] }}1a;color:{{ $s['color'] }};display:flex;align-items:center;justify-content:center;font-size:.85rem;">
                            <i class="bi {{ $s['icon'] }}"></i>
                        </div>
                        <span style="font-size:.83rem;color:#4a6a4a;">{{ $s['label'] }}</span>
                    </div>
                    <span style="font-size:.9rem;font-weight:700;color:#1a2e1a;">{{ $s['val'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ── FACTURES RÉCENTES ─────────────────────────────────────── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history" style="color:var(--green-600);"></i>
            <span>Factures récentes</span>
        </div>
        <a href="{{ route('factures.index') }}" class="btn-ghost" style="font-size:.8rem;padding:5px 12px;">
            Voir tout <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th class="text-end">Montant TTC</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            @forelse($factures_recentes as $f)
                <tr style="cursor:pointer;" onclick="window.location='{{ route('factures.show', $f) }}'">
                    <td>
                        <a href="{{ route('factures.show', $f) }}" class="fw-600 text-decoration-none" style="color:var(--green-700);">
                            {{ $f->numero_facture }}
                        </a>
                    </td>
                    <td style="color:#2d4a2d;">{{ $f->client->nom ?? '-' }} {{ $f->client->prenom ?? '' }}</td>
                    @php
                        $tc = ['vente'=>'badge-vente','proforma'=>'badge-proforma','bordereau'=>'badge-bordereau'][$f->type] ?? 'badge-brouillon';
                        $sc = ['payée'=>'badge-payee','envoyée'=>'badge-envoyee','brouillon'=>'badge-brouillon','annulée'=>'badge-annulee'][$f->statut] ?? 'badge-brouillon';
                    @endphp
                    <td><span class="badge {{ $tc }}">{{ ucfirst($f->type) }}</span></td>
                    <td class="text-end fw-600" style="color:#1a2e1a;">
                        {{ number_format($f->montant_ttc, 0, ',', ' ') }} <span style="font-size:.72rem;color:#6b8c6b;">FCFA</span>
                    </td>
                    <td><span class="badge {{ $sc }}">{{ ucfirst($f->statut) }}</span></td>
                    <td style="color:#6b8c6b;font-size:.82rem;">{{ $f->date_facture->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div style="color:#b8d4b8;">
                            <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                            <span style="font-size:.875rem;">Aucune facture pour le moment.</span>
                        </div>
                        @can('creer-factures')
                        <a href="{{ route('factures.create') }}" class="btn-green d-inline-flex mt-3" style="font-size:.82rem;">
                            <i class="bi bi-plus-lg"></i>Créer la première
                        </a>
                        @endcan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
