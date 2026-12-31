@extends('layouts.app')
@section('title', $client->nom.' '.$client->prenom)
@section('breadcrumb', 'Clients / '.$client->nom)

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <div style="width:48px;height:48px;border-radius:12px;background:var(--green-600);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.2rem;">
            {{ strtoupper(substr($client->nom, 0, 1)) }}
        </div>
        <div>
            <h1 class="page-title mb-0" style="font-size:1.2rem;">{{ $client->nom }} {{ $client->prenom }}</h1>
            <span class="badge badge-code mt-1">{{ $client->code_client }}</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('clients.edit', $client) }}" class="btn-ghost" style="color:#d97706;border-color:#fde68a;">
            <i class="bi bi-pencil"></i>Modifier
        </a>
        <a href="{{ route('clients.index') }}" class="btn-ghost">
            <i class="bi bi-arrow-left"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Infos client --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header card-header-green">
                <i class="bi bi-person-vcard me-2" style="color:var(--green-600);"></i>Informations
            </div>
            <div class="card-body p-4">
                @php
                    $fields = [
                        ['icon'=>'bi-hash',       'label'=>'Code',       'val'=>$client->code_client],
                        ['icon'=>'bi-person',     'label'=>'Nom',        'val'=>$client->nom],
                        ['icon'=>'bi-person',     'label'=>'Prénom',     'val'=>$client->prenom ?? '—'],
                        ['icon'=>'bi-phone',      'label'=>'Téléphone',  'val'=>$client->telephone ?? '—'],
                        ['icon'=>'bi-envelope',   'label'=>'Email',      'val'=>$client->email ?? '—'],
                        ['icon'=>'bi-geo-alt',    'label'=>'Adresse',    'val'=>$client->adresse ?? '—'],
                        ['icon'=>'bi-building',   'label'=>'Ville',      'val'=>$client->ville ?? '—'],
                        ['icon'=>'bi-calendar3',  'label'=>'Inscrit le', 'val'=>$client->created_at->format('d/m/Y')],
                    ];
                @endphp
                @foreach($fields as $f)
                <div class="d-flex gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f0f5f0!important;">
                    <div style="width:28px;height:28px;border-radius:7px;background:var(--green-50);color:var(--green-600);display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;">
                        <i class="bi {{ $f['icon'] }}"></i>
                    </div>
                    <div>
                        <div style="font-size:.7rem;color:#6b8c6b;text-transform:uppercase;letter-spacing:.04em;">{{ $f['label'] }}</div>
                        <div style="font-size:.85rem;font-weight:500;color:#1a2e1a;">{{ $f['val'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Factures du client --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header card-header-green d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2" style="color:var(--green-600);"></i>Factures
                    <span class="ms-1" style="background:var(--green-100);color:var(--green-800);padding:2px 8px;border-radius:99px;font-size:.75rem;">{{ $client->factures->count() }}</span>
                </span>
                @can('creer-factures')
                <a href="{{ route('factures.create') }}" class="btn-green" style="font-size:.8rem;padding:5px 12px;">
                    <i class="bi bi-plus-lg"></i>Nouvelle facture
                </a>
                @endcan
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th class="text-end">Montant TTC</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($client->factures as $f)
                        <tr onclick="window.location='{{ route('factures.show', $f) }}'" style="cursor:pointer;">
                            <td>
                                <a href="{{ route('factures.show', $f) }}" class="fw-600 text-decoration-none" style="color:var(--green-700);">
                                    {{ $f->numero_facture }}
                                </a>
                            </td>
                            @php
                                $tc = ['vente'=>'badge-vente','proforma'=>'badge-proforma','bordereau'=>'badge-bordereau'][$f->type] ?? 'badge-brouillon';
                                $sc = ['payée'=>'badge-payee','envoyée'=>'badge-envoyee','brouillon'=>'badge-brouillon','annulée'=>'badge-annulee'][$f->statut] ?? 'badge-brouillon';
                            @endphp
                            <td><span class="badge {{ $tc }}">{{ ucfirst($f->type) }}</span></td>
                            <td style="color:#6b8c6b;font-size:.82rem;">{{ $f->date_facture->format('d/m/Y') }}</td>
                            <td class="text-end fw-600" style="color:#1a2e1a;">
                                {{ number_format($f->montant_ttc, 0, ',', ' ') }}
                                <span style="font-size:.7rem;color:#6b8c6b;">FCFA</span>
                            </td>
                            <td><span class="badge {{ $sc }}">{{ ucfirst($f->statut) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4" style="color:#b8d4b8;">
                                <i class="bi bi-receipt" style="font-size:1.8rem;display:block;margin-bottom:6px;"></i>
                                Aucune facture pour ce client.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
