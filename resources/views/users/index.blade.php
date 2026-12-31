@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('breadcrumb', 'Administration / Utilisateurs')

@section('content')
@php
$s = $sort;
$d = $dir;
$sortUrl  = fn($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => ($s === $col && $d === 'asc') ? 'desc' : 'asc', 'page' => 1]);
$sortIcon = fn($col) => $s === $col ? ($d === 'asc' ? 'bi-sort-up-alt' : 'bi-sort-down-alt') : 'bi-arrow-down-up';
$sortClr  = fn($col) => $s === $col ? 'color:var(--green-600)' : 'color:#c0cfc0';
$pp = request('per_page', 20);
$activeFilters = request()->hasAny(['search', 'role']);
@endphp

<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-people-fill"></i></span>
        Utilisateurs
        <span style="font-size:.72rem;font-weight:500;color:#6b8c6b;margin-left:6px;">{{ $users->total() }} au total</span>
    </h1>
    <a href="{{ route('users.create') }}" class="btn-green">
        <i class="bi bi-person-plus-fill"></i> Nouvel utilisateur
    </a>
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
        <form method="GET" action="{{ route('users.index') }}">
            <input type="hidden" name="sort" value="{{ $s }}">
            <input type="hidden" name="dir" value="{{ $d }}">
            <input type="hidden" name="per_page" value="{{ $pp }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" style="font-size:.78rem;">Recherche</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, adresse email…"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:.78rem;">Rôle</label>
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Tous les rôles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected(request('role') === $role)>{{ ['admin' => 'Administrateur'][$role] ?? ucfirst($role) }}</option>
                            @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-green" style="white-space:nowrap;flex:1;justify-content:center;">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                    @if($activeFilters)
                    <a href="{{ route('users.index', ['sort' => $s, 'dir' => $d, 'per_page' => $pp]) }}"
                       class="btn-ghost" style="white-space:nowrap;">
                        <i class="bi bi-x-lg"></i> Réinitialiser
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>
                        <a href="{{ $sortUrl('name') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Nom <i class="bi {{ $sortIcon('name') }}" style="{{ $sortClr('name') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('email') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Email <i class="bi {{ $sortIcon('email') }}" style="{{ $sortClr('email') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('role') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Rôle <i class="bi {{ $sortIcon('role') }}" style="{{ $sortClr('role') }}"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('created_at') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color:inherit;">
                            Inscrit le <i class="bi {{ $sortIcon('created_at') }}" style="{{ $sortClr('created_at') }}"></i>
                        </a>
                    </th>
                    <th style="width:100px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:8px;background:var(--green-600);
                                        display:flex;align-items:center;justify-content:center;
                                        color:#fff;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.875rem;">{{ $user->name }}</div>
                                @if($user->id === auth()->id())
                                    <div style="font-size:.7rem;color:var(--green-600);">Vous</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="color:#4b6b4b;">{{ $user->email }}</td>
                    <td>
                        @php
                            $roleStyles = [
                                'admin'        => 'background:#fef3c7;color:#92400e;',
                                'gestionnaire' => 'background:#dbeafe;color:#1e3a8a;',
                                'lecteur'      => 'background:#f3f4f6;color:#374151;',
                            ];
                            $roleLabels = [
                                'admin'        => 'Administrateur',
                                'gestionnaire' => 'Gestionnaire',
                                'lecteur'      => 'Lecteur',
                            ];
                        @endphp
                        <span class="badge" style="{{ $roleStyles[$user->role] ?? 'background:#ede9fe;color:#5b21b6;' }}">
                            {{ $roleLabels[$user->role] ?? $user->role }}
                        </span>
                    </td>
                    <td style="color:#6b8c6b;font-size:.82rem;">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm" title="Modifier"
                               style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;border-radius:7px;padding:4px 9px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form id="del-user-{{ $user->id }}" method="POST" action="{{ route('users.destroy', $user) }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm" title="Supprimer"
                                        style="background:#fff5f5;color:#dc2626;border:1px solid #fecaca;border-radius:7px;padding:4px 9px;"
                                        onclick="confirmDelete('del-user-{{ $user->id }}', 'Supprimer cet utilisateur ?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5" style="color:#9cad9c;">
                        <i class="bi bi-people display-6 d-block mb-2"></i>
                        Aucun utilisateur trouvé{{ $activeFilters ? ' pour ces filtres' : '' }}.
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
            @if($users->hasPages())
                {{ $users->firstItem() }}–{{ $users->lastItem() }} sur {{ $users->total() }} résultat(s)
            @else
                {{ $users->total() }} résultat(s)
            @endif
        </span>
        @if($users->hasPages())
        <div>{{ $users->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection
