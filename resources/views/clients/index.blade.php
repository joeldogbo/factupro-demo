@extends('layouts.app')
@section('title', 'Clients')
@section('breadcrumb', 'Clients')

@section('content')
@php
$s = $sort;
$d = $dir;
$sortUrl  = fn($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($s === $col && $d === 'asc') ? 'desc' : 'asc', 'page' => 1]);
$sortIcon = fn($col) => $s === $col ? ($d === 'asc' ? 'bi-sort-up-alt' : 'bi-sort-down-alt') : 'bi-arrow-down-up';
$sortClr  = fn($col) => $s === $col ? 'color:var(--green-600)' : 'color:#c0cfc0';
$pp = request('per_page', 20);
$activeFilters = request()->hasAny(['search', 'ville']);
@endphp

<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-people"></i></span>
        Clients
        <span style="font-size:.72rem;font-weight:500;color:#6b8c6b;margin-left:6px;">{{ $clients->total() }} au total</span>
    </h1>
    @can('creer-clients')
    <a href="{{ route('clients.create') }}" class="btn-green">
        <i class="bi bi-person-plus"></i>Nouveau Client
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
        <form method="GET" action="{{ route('clients.index') }}">
            <input type="hidden" name="sort" value="{{ $s }}">
            <input type="hidden" name="dir" value="{{ $d }}">
            <input type="hidden" name="per_page" value="{{ $pp }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" style="font-size:.78rem;">Recherche</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, code client, email, téléphone…"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:.78rem;">Ville</label>
                    <select name="ville" class="form-select form-select-sm">
                        <option value="">Toutes les villes</option>
                        @foreach($villes as $v)
                        <option value="{{ $v }}" {{ request('ville') === $v ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-green" style="white-space:nowrap;flex:1;justify-content:center;">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                    @if($activeFilters)
                    <a href="{{ route('clients.index', ['sort' => $s, 'dir' => $d, 'per_page' => $pp]) }}"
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
                        <a href="{{ $sortUrl('code_client') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Code <i class="bi {{ $sortIcon('code_client') }}" style="{{ $sortClr('code_client') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('nom') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Nom complet <i class="bi {{ $sortIcon('nom') }}" style="{{ $sortClr('nom') }}"></i>
                        </a>
                    </th>
                    <th>Téléphone</th>
                    <th>
                        <a href="{{ $sortUrl('email') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Email <i class="bi {{ $sortIcon('email') }}" style="{{ $sortClr('email') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('ville') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Ville <i class="bi {{ $sortIcon('ville') }}" style="{{ $sortClr('ville') }}"></i>
                        </a>
                    </th>
                    <th class="text-center" style="width:120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($clients as $client)
                <tr>
                    <td><span class="badge badge-code">{{ $client->code_client }}</span></td>
                    <td>
                        <a href="{{ route('clients.show', $client) }}" class="text-decoration-none fw-600" style="color:var(--green-700);">
                            {{ $client->nom }}
                        </a>
                        @if($client->prenom)
                        <span style="color:#4a6a4a;font-weight:400;"> {{ $client->prenom }}</span>
                        @endif
                    </td>
                    <td style="color:#4a6a4a;font-size:.85rem;">{{ $client->telephone ?? '—' }}</td>
                    <td style="color:#4a6a4a;font-size:.85rem;">{{ $client->email ?? '—' }}</td>
                    <td>
                        @if($client->ville)
                        <span style="font-size:.8rem;background:#f0f5f0;color:#2d4a2d;padding:3px 8px;border-radius:99px;">
                            <i class="bi bi-geo-alt me-1"></i>{{ $client->ville }}
                        </span>
                        @else —
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-sm" title="Voir"
                               style="background:var(--green-50);color:var(--green-700);border:1px solid var(--green-200);border-radius:7px;padding:4px 9px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('modifier-clients')
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm" title="Modifier"
                               style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;border-radius:7px;padding:4px 9px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('supprimer-clients')
                            <form id="del-client-{{ $client->id }}" method="POST" action="{{ route('clients.destroy', $client) }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm" title="Supprimer"
                                        style="background:#fff5f5;color:#dc2626;border:1px solid #fecaca;border-radius:7px;padding:4px 9px;"
                                        onclick="confirmDelete('del-client-{{ $client->id }}', 'Supprimer ce client ?')">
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
                            <i class="bi bi-people" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                            <span style="font-size:.875rem;">Aucun client trouvé{{ $activeFilters ? ' pour ces filtres' : '' }}.</span>
                        </div>
                        @can('creer-clients')
                        @if(!$activeFilters)
                        <a href="{{ route('clients.create') }}" class="btn-green d-inline-flex mt-3" style="font-size:.82rem;">
                            <i class="bi bi-person-plus"></i>Ajouter un client
                        </a>
                        @endif
                        @endcan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer : per-page + count + pagination --}}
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
            @if($clients->hasPages())
                {{ $clients->firstItem() }}–{{ $clients->lastItem() }} sur {{ $clients->total() }} résultat(s)
            @else
                {{ $clients->total() }} résultat(s)
            @endif
        </span>
        @if($clients->hasPages())
        <div>{{ $clients->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
