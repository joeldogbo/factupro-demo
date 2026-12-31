@extends('layouts.app')
@section('title', 'Rôles & Permissions')
@section('breadcrumb', 'Administration / Rôles')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-shield-lock-fill"></i></span>
        Rôles & Permissions
    </h1>
    <a href="{{ route('roles.create') }}" class="btn-green">
        <i class="bi bi-plus-lg"></i> Nouveau rôle
    </a>
</div>

<div class="row g-4">
    @foreach($roles as $role)
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between"
                 style="background:var(--green-50);border-color:var(--green-100);">
                <div class="d-flex align-items-center gap-2">
                    @php
                        $icons = ['admin'=>'bi-shield-fill-check','gestionnaire'=>'bi-person-fill-gear','lecteur'=>'bi-eye-fill'];
                        $colors= ['admin'=>'#dc2626','gestionnaire'=>'#d97706','lecteur'=>'#16a34a'];
                        $descs = [
                            'admin'        => 'Accès total. Configure utilisateurs, rôles, paramètres et consulte tout l\'historique système.',
                            'gestionnaire' => 'Opérations quotidiennes : crée et modifie factures, clients, produits. Ne peut pas supprimer ni administrer.',
                            'lecteur'      => 'Consultation uniquement. Voit et exporte les données, mais ne peut rien créer ni modifier.',
                        ];
                        $caps = [
                            'admin'        => [['Tout créer / modifier / supprimer','#16a34a'],['Gérer utilisateurs & rôles','#16a34a'],['Voir historique & paramètres','#16a34a']],
                            'gestionnaire' => [['Créer & modifier factures/clients/produits','#16a34a'],['Changer le statut des factures','#16a34a'],['Aucune suppression · Aucune admin','#dc2626']],
                            'lecteur'      => [['Voir et exporter les factures (PDF)','#16a34a'],['Consulter clients & produits','#16a34a'],['Aucune création · Aucune modification','#dc2626']],
                        ];
                        $ic = $icons[$role->name] ?? 'bi-shield';
                        $cl = $colors[$role->name] ?? '#6b7280';
                        $desc = $descs[$role->name] ?? 'Rôle personnalisé.';
                        $cap  = $caps[$role->name]  ?? [];
                    @endphp
                    <span style="width:32px;height:32px;border-radius:8px;background:{{ $cl }}20;color:{{ $cl }};
                                 display:flex;align-items:center;justify-content:center;">
                        <i class="bi {{ $ic }}"></i>
                    </span>
                    <div>
                        <div style="font-weight:700;font-size:.9rem;color:#0a1f0a;text-transform:capitalize;">{{ $role->name }}</div>
                        <div style="font-size:.72rem;color:#6b8c6b;">{{ $role->users_count }} utilisateur(s)</div>
                    </div>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm"
                       style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;border-radius:7px;padding:4px 9px;">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @if(!in_array($role->name, ['admin','gestionnaire','lecteur']))
                    <form id="del-role-{{ $role->id }}" method="POST" action="{{ route('roles.destroy', $role) }}">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-sm"
                                style="background:#fff5f5;color:#dc2626;border:1px solid #fecaca;border-radius:7px;padding:4px 9px;"
                                onclick="confirmDelete('del-role-{{ $role->id }}', 'Supprimer le rôle « {{ $role->name }} » ?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="card-body p-3">
                {{-- Description du rôle --}}
                <div class="mb-3 p-2" style="background:{{ $cl }}12;border-radius:8px;border-left:3px solid {{ $cl }};">
                    <p style="font-size:.78rem;color:#374151;margin:0;line-height:1.5;">{{ $desc }}</p>
                </div>
                {{-- Capacités clés --}}
                @if($cap)
                <div class="mb-3">
                    @foreach($cap as [$txt, $col])
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi {{ $col === '#16a34a' ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"
                           style="color:{{ $col }};font-size:.72rem;flex-shrink:0;"></i>
                        <span style="font-size:.76rem;color:#374151;">{{ $txt }}</span>
                    </div>
                    @endforeach
                </div>
                <hr style="border-color:var(--green-100);margin:10px 0;">
                @endif
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--green-600);margin-bottom:10px;">
                    {{ $role->permissions->count() }} permission(s)
                </div>
                @if($role->permissions->isEmpty())
                    <p style="font-size:.8rem;color:#9cad9c;">Aucune permission assignée.</p>
                @else
                    @foreach($role->permissions->groupBy('group') as $group => $perms)
                    <div class="mb-2">
                        <div style="font-size:.68rem;color:#6b8c6b;font-weight:600;margin-bottom:4px;">{{ $group }}</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($perms as $perm)
                            <span class="badge" style="background:var(--green-50);color:var(--green-800);font-size:.62rem;font-weight:500;border:1px solid var(--green-100);">
                                {{ $perm->name }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Tableau récap permissions --}}
<div class="card mt-4">
    <div class="card-header"><i class="bi bi-table me-2 text-success"></i>Matrice des permissions</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:.8rem;">
            <thead>
                <tr>
                    <th>Permission</th>
                    <th>Groupe</th>
                    @foreach($roles as $r)
                    <th class="text-center" style="text-transform:capitalize;">{{ $r->name }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    use Spatie\Permission\Models\Permission;
                    $allPerms = Permission::orderBy('group')->orderBy('name')->get();
                @endphp
                @foreach($allPerms as $perm)
                <tr>
                    <td style="font-family:monospace;font-size:.75rem;">{{ $perm->name }}</td>
                    <td><span class="badge" style="background:#f0f5f0;color:#4b6b4b;">{{ $perm->group }}</span></td>
                    @foreach($roles as $r)
                    <td class="text-center">
                        @if($r->permissions->contains('name', $perm->name))
                            <i class="bi bi-check-circle-fill" style="color:#16a34a;"></i>
                        @else
                            <i class="bi bi-x-circle" style="color:#e5e7eb;"></i>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
