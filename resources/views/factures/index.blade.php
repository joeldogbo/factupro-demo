@extends('layouts.app')
@section('title', 'Factures')
@section('breadcrumb', 'Factures')

@section('content')
@php
$s = $sort;
$d = $dir;
$sortUrl  = fn($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($s === $col && $d === 'asc') ? 'desc' : 'asc', 'page' => 1]);
$sortIcon = fn($col) => $s === $col ? ($d === 'asc' ? 'bi-sort-up-alt' : 'bi-sort-down-alt') : 'bi-arrow-down-up';
$sortClr  = fn($col) => $s === $col ? 'color:var(--green-600)' : 'color:#c0cfc0';
$pp = request('per_page', 20);
$activeFilters = request()->hasAny(['search', 'type', 'statut', 'date_debut', 'date_fin']);
@endphp

<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-receipt"></i></span>
        Factures
        <span style="font-size:.72rem;font-weight:500;color:#6b8c6b;margin-left:6px;">{{ $factures->total() }} au total</span>
    </h1>
    @can('creer-factures')
    <a href="{{ route('factures.create') }}" class="btn-green">
        <i class="bi bi-plus-lg"></i>Nouvelle Facture
    </a>
    @endcan
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-header card-header-green d-flex align-items-center gap-2" style="padding:10px 16px;">
        <i class="bi bi-funnel" style="color:var(--green-600);"></i>
        <span style="font-size:.83rem;font-weight:600;color:var(--green-700);">Filtres et recherche</span>
        @if($activeFilters)
        <span class="badge ms-1" style="background:var(--green-600);color:#fff;font-size:.65rem;">Actifs</span>
        @endif
    </div>
    <div class="card-body py-3 px-4">
        <form method="GET" action="{{ route('factures.index') }}">
            <input type="hidden" name="sort" value="{{ $s }}">
            <input type="hidden" name="dir" value="{{ $d }}">
            <input type="hidden" name="per_page" value="{{ $pp }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" style="font-size:.78rem;">Recherche</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="N° facture, nom client…"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Type</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="vente"     {{ request('type') === 'vente'     ? 'selected' : '' }}>Vente</option>
                        <option value="proforma"  {{ request('type') === 'proforma'  ? 'selected' : '' }}>Proforma</option>
                        <option value="bordereau" {{ request('type') === 'bordereau' ? 'selected' : '' }}>Bordereau</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Statut</label>
                    <select name="statut" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="brouillon" {{ request('statut') === 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                        <option value="envoyée"   {{ request('statut') === 'envoyée'   ? 'selected' : '' }}>Envoyée</option>
                        <option value="payée"     {{ request('statut') === 'payée'     ? 'selected' : '' }}>Payée</option>
                        <option value="annulée"   {{ request('statut') === 'annulée'   ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Du</label>
                    <input type="date" name="date_debut" class="form-control form-control-sm" value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Au</label>
                    <input type="date" name="date_fin" class="form-control form-control-sm" value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn-green" style="padding:7px 10px;flex:1;justify-content:center;">
                        <i class="bi bi-funnel"></i>
                    </button>
                    @if($activeFilters)
                    <a href="{{ route('factures.index', ['sort' => $s, 'dir' => $d, 'per_page' => $pp]) }}"
                       class="btn-ghost" style="padding:7px 10px;">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tableau --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $sortUrl('numero_facture') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            N° Facture <i class="bi {{ $sortIcon('numero_facture') }}" style="{{ $sortClr('numero_facture') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('type') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Type <i class="bi {{ $sortIcon('type') }}" style="{{ $sortClr('type') }}"></i>
                        </a>
                    </th>
                    <th>Client</th>
                    <th>
                        <a href="{{ $sortUrl('date_facture') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Date <i class="bi {{ $sortIcon('date_facture') }}" style="{{ $sortClr('date_facture') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('date_echeance') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Échéance <i class="bi {{ $sortIcon('date_echeance') }}" style="{{ $sortClr('date_echeance') }}"></i>
                        </a>
                    </th>
                    <th class="text-end">
                        <a href="{{ $sortUrl('montant_ttc') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 justify-content-end w-100" style="color:inherit;">
                            Montant TTC <i class="bi {{ $sortIcon('montant_ttc') }}" style="{{ $sortClr('montant_ttc') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('statut') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Statut <i class="bi {{ $sortIcon('statut') }}" style="{{ $sortClr('statut') }}"></i>
                        </a>
                    </th>
                    <th class="text-center" style="width:80px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($factures as $facture)
                <tr>
                    <td>
                        <a href="{{ route('factures.show', $facture) }}" class="fw-600 text-decoration-none" style="color:var(--green-700);">
                            {{ $facture->numero_facture }}
                        </a>
                    </td>
                    @php
                        $typeClass = ['vente'=>'badge-vente','proforma'=>'badge-proforma','bordereau'=>'badge-bordereau'][$facture->type] ?? 'badge-brouillon';
                    @endphp
                    <td><span class="badge {{ $typeClass }}">{{ ucfirst($facture->type) }}</span></td>
                    <td style="color:#2d4a2d;">
                        {{ $facture->client->nom ?? '—' }}
                        {{ $facture->client->prenom ?? '' }}
                    </td>
                    <td style="color:#6b8c6b;font-size:.82rem;">{{ $facture->date_facture->format('d/m/Y') }}</td>
                    <td>
                        @if($facture->date_echeance)
                            @php $overdue = $facture->statut !== 'payée' && $facture->date_echeance->isPast(); @endphp
                            <span class="{{ $overdue ? 'fw-600' : '' }}" style="{{ $overdue ? 'color:#dc2626;' : 'color:#6b8c6b;' }}font-size:.82rem;">
                                {{ $facture->date_echeance->format('d/m/Y') }}
                                @if($overdue)<i class="bi bi-exclamation-triangle-fill ms-1"></i>@endif
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end fw-600" style="color:#1a2e1a;">
                        {{ number_format($facture->montant_ttc, 0, ',', ' ') }}
                        <span style="font-size:.72rem;color:#6b8c6b;">FCFA</span>
                    </td>
                    @php
                        $statutClass = ['payée'=>'badge-payee','envoyée'=>'badge-envoyee','brouillon'=>'badge-brouillon','annulée'=>'badge-annulee'][$facture->statut] ?? 'badge-brouillon';
                    @endphp
                    <td><span class="badge {{ $statutClass }}">{{ ucfirst($facture->statut) }}</span></td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm"
                                    style="background:var(--green-50);border:1px solid var(--green-200);color:var(--green-700);border-radius:7px;padding:4px 10px;"
                                    data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('factures.show', $facture) }}">
                                    <i class="bi bi-eye me-2" style="color:var(--green-600);"></i>Voir</a></li>
                                @can('modifier-factures')
                                @if($facture->statut === 'brouillon')
                                <li><a class="dropdown-item" href="{{ route('factures.edit', $facture) }}">
                                    <i class="bi bi-pencil me-2" style="color:#d97706;"></i>Modifier</a></li>
                                @endif
                                @endcan
                                @can('exporter-factures')
                                <li><a class="dropdown-item" href="{{ route('factures.pdf', $facture) }}" target="_blank">
                                    <i class="bi bi-file-pdf me-2" style="color:#dc2626;"></i>Télécharger PDF</a></li>
                                @endcan
                                @can('creer-factures')
                                <li>
                                    <form id="dup-facture-{{ $facture->id }}" method="POST" action="{{ route('factures.dupliquer', $facture) }}">
                                        @csrf
                                        <button type="button" class="dropdown-item"
                                                onclick="confirmAction('dup-facture-{{ $facture->id }}', 'Dupliquer la facture', 'Une copie brouillon sera créée.', 'Dupliquer')">
                                            <i class="bi bi-copy me-2" style="color:#6b7280;"></i>Dupliquer
                                        </button>
                                    </form>
                                </li>
                                @endcan
                                @can('modifier-factures')
                                <li><hr class="dropdown-divider"></li>
                                @php $nextStatuts = ['brouillon'=>'Marquer envoyée','envoyée'=>'Marquer payée','payée'=>null,'annulée'=>null]; @endphp
                                @if($nextStatuts[$facture->statut] ?? false)
                                <li>
                                    <form method="POST" action="{{ route('factures.statut', $facture) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="statut" value="{{ $facture->statut === 'brouillon' ? 'envoyée' : 'payée' }}">
                                        <button type="submit" class="dropdown-item" style="color:var(--green-700);">
                                            <i class="bi bi-arrow-right-circle me-2"></i>{{ $nextStatuts[$facture->statut] }}
                                        </button>
                                    </form>
                                </li>
                                @endif
                                @endcan
                                @can('supprimer-factures')
                                @if($facture->statut === 'brouillon')
                                <li>
                                    <form id="del-facture-{{ $facture->id }}" method="POST" action="{{ route('factures.destroy', $facture) }}">
                                        @csrf @method('DELETE')
                                        <button type="button" class="dropdown-item text-danger"
                                                onclick="confirmDelete('del-facture-{{ $facture->id }}', 'Supprimer définitivement cette facture ?')">
                                            <i class="bi bi-trash me-2"></i>Supprimer
                                        </button>
                                    </form>
                                </li>
                                @endif
                                @endcan
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div style="color:#b8d4b8;">
                            <i class="bi bi-receipt" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                            <span style="font-size:.875rem;">Aucune facture trouvée{{ $activeFilters ? ' pour ces filtres' : '' }}.</span>
                        </div>
                        @can('creer-factures')
                        @if(!$activeFilters)
                        <a href="{{ route('factures.create') }}" class="btn-green d-inline-flex mt-3" style="font-size:.82rem;">
                            <i class="bi bi-plus-lg"></i>Créer une facture
                        </a>
                        @endif
                        @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-3 border-top"
         style="border-color:#ecf5ec!important;">
        <div class="d-flex align-items-center gap-1">
            <span style="font-size:.75rem;color:#6b8c6b;white-space:nowrap;">Par page :</span>
            @foreach([10, 20, 50, 'all'] as $ppOpt)
            <a href="{{ request()->fullUrlWithQuery(['per_page' => $ppOpt, 'page' => 1]) }}"
               style="font-size:.75rem;padding:3px 10px;border-radius:6px;text-decoration:none;border:1px solid;white-space:nowrap;
                      {{ (string)$pp === (string)$ppOpt ? 'background:var(--green-600);color:#fff;border-color:var(--green-600);' : 'background:#fff;color:var(--green-700);border-color:var(--green-200);' }}">
                {{ $ppOpt === 'all' ? 'Tous' : $ppOpt }}
            </a>
            @endforeach
        </div>
        <span style="font-size:.78rem;color:#6b8c6b;">
            @if($factures->hasPages())
                {{ $factures->firstItem() }}–{{ $factures->lastItem() }} sur {{ $factures->total() }} résultat(s)
            @else
                {{ $factures->total() }} résultat(s)
            @endif
        </span>
        @if($factures->hasPages())
        <div>{{ $factures->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
