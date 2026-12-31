@extends('layouts.app')
@section('title', 'Produits')
@section('breadcrumb', 'Produits')

@section('content')
@php
$s = $sort;
$d = $dir;
$sortUrl  = fn($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($s === $col && $d === 'asc') ? 'desc' : 'asc', 'page' => 1]);
$sortIcon = fn($col) => $s === $col ? ($d === 'asc' ? 'bi-sort-up-alt' : 'bi-sort-down-alt') : 'bi-arrow-down-up';
$sortClr  = fn($col) => $s === $col ? 'color:var(--green-600)' : 'color:#c0cfc0';
$pp = request('per_page', 20);
$activeFilters = request()->hasAny(['search', 'unite', 'stock_filter']);
@endphp

<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-box-seam"></i></span>
        Produits & Services
        <span style="font-size:.72rem;font-weight:500;color:#6b8c6b;margin-left:6px;">{{ $produits->total() }} au total</span>
    </h1>
    @can('creer-produits')
    <a href="{{ route('produits.create') }}" class="btn-green">
        <i class="bi bi-plus-lg"></i>Nouveau Produit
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
        <form method="GET" action="{{ route('produits.index') }}">
            <input type="hidden" name="sort" value="{{ $s }}">
            <input type="hidden" name="dir" value="{{ $d }}">
            <input type="hidden" name="per_page" value="{{ $pp }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.78rem;">Recherche</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Désignation, code produit…"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Unité</label>
                    <select name="unite" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        @foreach($unites as $u)
                        <option value="{{ $u }}" {{ request('unite') === $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:.78rem;">Stock</label>
                    <select name="stock_filter" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="rupture" {{ request('stock_filter') === 'rupture' ? 'selected' : '' }}>En rupture</option>
                        <option value="faible"  {{ request('stock_filter') === 'faible'  ? 'selected' : '' }}>Faible (≤ 5)</option>
                        <option value="ok"      {{ request('stock_filter') === 'ok'      ? 'selected' : '' }}>OK (&gt; 5)</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-green" style="white-space:nowrap;flex:1;justify-content:center;">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                    @if($activeFilters)
                    <a href="{{ route('produits.index', ['sort' => $s, 'dir' => $d, 'per_page' => $pp]) }}"
                       class="btn-ghost" style="white-space:nowrap;">
                        <i class="bi bi-x-lg"></i> Réinitialiser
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
                    <th style="width:120px;">
                        <a href="{{ $sortUrl('code_produit') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Code <i class="bi {{ $sortIcon('code_produit') }}" style="{{ $sortClr('code_produit') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('designation') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Désignation <i class="bi {{ $sortIcon('designation') }}" style="{{ $sortClr('designation') }}"></i>
                        </a>
                    </th>
                    <th class="text-end">
                        <a href="{{ $sortUrl('prix_unitaire') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 justify-content-end w-100" style="color:inherit;">
                            Prix unitaire <i class="bi {{ $sortIcon('prix_unitaire') }}" style="{{ $sortClr('prix_unitaire') }}"></i>
                        </a>
                    </th>
                    <th>Unité</th>
                    <th class="text-center">
                        <a href="{{ $sortUrl('stock') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 justify-content-center w-100" style="color:inherit;">
                            Stock <i class="bi {{ $sortIcon('stock') }}" style="{{ $sortClr('stock') }}"></i>
                        </a>
                    </th>
                    <th class="text-center" style="width:110px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($produits as $produit)
                <tr>
                    <td><span class="badge badge-code">{{ $produit->code_produit }}</span></td>
                    <td>
                        <div style="font-weight:600;color:#1a2e1a;">{{ $produit->designation }}</div>
                        @if($produit->description)
                        <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;">{{ Str::limit($produit->description, 60) }}</div>
                        @endif
                    </td>
                    <td class="text-end fw-600" style="color:#1a2e1a;">
                        {{ number_format($produit->prix_unitaire, 0, ',', ' ') }}
                        <span style="font-size:.72rem;color:#6b8c6b;">FCFA</span>
                    </td>
                    <td>
                        <span style="font-size:.78rem;background:#f0f5f0;color:#2d4a2d;padding:3px 8px;border-radius:99px;">
                            {{ $produit->unite }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($produit->stock === 0 && ! $produit->gereStock())
                            <span style="font-size:.75rem;color:#6b8c6b;">Service</span>
                        @elseif($produit->stock === 0)
                            <span class="badge" style="background:#fee2e2;color:#7f1d1d;">Rupture</span>
                        @elseif($produit->stock <= 5)
                            <span class="badge" style="background:#fef9c3;color:#713f12;">
                                <i class="bi bi-exclamation-triangle me-1"></i>{{ $produit->stock }}
                            </span>
                        @else
                            <span class="badge" style="background:#dcfce7;color:#14532d;">{{ $produit->stock }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('produits.show', $produit) }}" class="btn btn-sm" title="Voir"
                               style="background:var(--green-50);color:var(--green-700);border:1px solid var(--green-200);border-radius:7px;padding:4px 9px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('modifier-produits')
                            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm" title="Modifier"
                               style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;border-radius:7px;padding:4px 9px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('supprimer-produits')
                            <form id="del-produit-{{ $produit->id }}" method="POST" action="{{ route('produits.destroy', $produit) }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm" title="Supprimer"
                                        style="background:#fff5f5;color:#dc2626;border:1px solid #fecaca;border-radius:7px;padding:4px 9px;"
                                        onclick="confirmDelete('del-produit-{{ $produit->id }}', 'Supprimer ce produit ?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div style="color:#b8d4b8;">
                            <i class="bi bi-box-seam" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                            <span style="font-size:.875rem;">Aucun produit trouvé{{ $activeFilters ? ' pour ces filtres' : '' }}.</span>
                        </div>
                        @can('creer-produits')
                        @if(!$activeFilters)
                        <a href="{{ route('produits.create') }}" class="btn-green d-inline-flex mt-3" style="font-size:.82rem;">
                            <i class="bi bi-plus-lg"></i>Ajouter un produit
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
            @if($produits->hasPages())
                {{ $produits->firstItem() }}–{{ $produits->lastItem() }} sur {{ $produits->total() }} résultat(s)
            @else
                {{ $produits->total() }} résultat(s)
            @endif
        </span>
        @if($produits->hasPages())
        <div>{{ $produits->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
