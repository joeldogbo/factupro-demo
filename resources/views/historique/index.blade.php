@extends('layouts.app')

@section('title', 'Historique des activités')
@section('breadcrumb', 'Historique')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-clock-history"></i></span>
        Historique des activités
    </h1>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('historique.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-3">
                <label class="form-label mb-1" style="font-size:.78rem;">Action</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">Toutes les actions</option>
                    @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                            {{ ucfirst($action) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label mb-1" style="font-size:.78rem;">Module</label>
                <select name="modele" class="form-select form-select-sm">
                    <option value="">Tous les modules</option>
                    @foreach($modeles as $modele)
                        <option value="{{ $modele }}" {{ request('modele') === $modele ? 'selected' : '' }}>
                            {{ $modele }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label mb-1" style="font-size:.78rem;">Utilisateur</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label mb-1" style="font-size:.78rem;">Du</label>
                <input type="date" name="date_debut" class="form-control form-control-sm"
                       value="{{ request('date_debut') }}">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label mb-1" style="font-size:.78rem;">Au</label>
                <input type="date" name="date_fin" class="form-control form-control-sm"
                       value="{{ request('date_fin') }}">
            </div>
            <div class="col-sm-12 col-md-12 d-flex gap-2">
                <button type="submit" class="btn-green" style="padding:6px 16px;font-size:.82rem;">
                    <i class="bi bi-funnel-fill"></i> Filtrer
                </button>
                @if(request()->hasAny(['action','modele','user_id','date_debut','date_fin']))
                <a href="{{ route('historique.index') }}" class="btn-ghost" style="padding:6px 16px;font-size:.82rem;">
                    <i class="bi bi-x-circle"></i> Réinitialiser
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-activity me-2 text-success"></i>Journal d'activité</span>
        <span class="text-muted" style="font-size:.8rem;font-weight:400;">{{ $historiques->total() }} entrée(s)</span>
    </div>

    @if($historiques->isEmpty())
    <div class="text-center py-5" style="color:#9cad9c;">
        <i class="bi bi-clock-history display-5 d-block mb-3"></i>
        <div style="font-size:.95rem;font-weight:500;">Aucune activité enregistrée</div>
        <div style="font-size:.82rem;margin-top:4px;">Les actions effectuées dans l'application apparaîtront ici.</div>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>Utilisateur</th>
                    <th>Date</th>
                    <th style="width:100px;">IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($historiques as $h)
                <tr>
                    <td>
                        <div style="width:32px;height:32px;border-radius:8px;flex-shrink:0;
                                    background:{{ $h->couleur_action }}20;
                                    display:flex;align-items:center;justify-content:center;
                                    font-size:.9rem;color:{{ $h->couleur_action }};">
                            <i class="bi {{ $h->icone_action }}"></i>
                        </div>
                    </td>
                    <td>
                        @php
                            $actionStyles = [
                                'créé'     => 'background:#dcfce7;color:#14532d;',
                                'modifié'  => 'background:#fef3c7;color:#92400e;',
                                'supprimé' => 'background:#fee2e2;color:#7f1d1d;',
                                'statut'   => 'background:#dbeafe;color:#1e3a8a;',
                                'connexion'=> 'background:#ede9fe;color:#4c1d95;',
                            ];
                        @endphp
                        <span class="badge" style="{{ $actionStyles[$h->action] ?? 'background:#f3f4f6;color:#374151;' }}">
                            {{ ucfirst($h->action) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-code">{{ $h->modele }}</span>
                        @if($h->modele_id)
                            <span style="font-size:.72rem;color:#9cad9c;">#{{ $h->modele_id }}</span>
                        @endif
                    </td>
                    <td style="max-width:300px;">
                        <span style="font-size:.83rem;color:#2d4a2d;">{{ $h->description }}</span>
                    </td>
                    <td>
                        @if($h->user)
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:26px;height:26px;border-radius:6px;background:var(--green-600);
                                        display:flex;align-items:center;justify-content:center;
                                        color:#fff;font-weight:700;font-size:.65rem;flex-shrink:0;">
                                {{ strtoupper(substr($h->user->name, 0, 1)) }}
                            </div>
                            <span style="font-size:.82rem;font-weight:500;">{{ $h->user->name }}</span>
                        </div>
                        @else
                            <span style="color:#9cad9c;font-size:.8rem;">Système</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap;">
                        <div style="font-size:.8rem;color:#1a2e1a;">{{ $h->created_at->format('d/m/Y') }}</div>
                        <div style="font-size:.72rem;color:#9cad9c;">{{ $h->created_at->format('H:i:s') }}</div>
                    </td>
                    <td>
                        <span style="font-size:.72rem;color:#9cad9c;font-family:monospace;">{{ $h->ip_address ?? '-' }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($historiques->hasPages())
    <div class="card-footer bg-white border-top pt-3 pb-3 px-4" style="border-color:#f0f5f0 !important;">
        {{ $historiques->links() }}
    </div>
    @endif
    @endif
</div>
@endsection
