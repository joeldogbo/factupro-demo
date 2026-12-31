@extends('layouts.app')
@section('title', $facture->numero_facture)
@section('breadcrumb', 'Factures / '.$facture->numero_facture)

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <h1 class="page-title mb-0">
            <span class="title-icon"><i class="bi bi-receipt"></i></span>
            {{ $facture->numero_facture }}
        </h1>
        @php
            $sc = ['payée'=>'badge-payee','envoyée'=>'badge-envoyee','brouillon'=>'badge-brouillon','annulée'=>'badge-annulee'][$facture->statut] ?? 'badge-brouillon';
            $tc = ['vente'=>'badge-vente','proforma'=>'badge-proforma','bordereau'=>'badge-bordereau'][$facture->type] ?? 'badge-brouillon';
        @endphp
        <span class="badge {{ $sc }}" style="font-size:.8rem;padding:6px 14px;">{{ ucfirst($facture->statut) }}</span>
        <span class="badge {{ $tc }}" style="font-size:.8rem;padding:6px 14px;">{{ ucfirst($facture->type) }}</span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @can('exporter-factures')
        <a href="{{ route('factures.pdf', $facture) }}" target="_blank" class="btn-ghost"
           style="color:#dc2626;border-color:#fecaca;">
            <i class="bi bi-file-pdf"></i>PDF
        </a>
        @endcan
        @can('modifier-factures')
        @if($facture->statut === 'brouillon')
        <a href="{{ route('factures.edit', $facture) }}" class="btn-ghost" style="color:#d97706;border-color:#fde68a;">
            <i class="bi bi-pencil"></i>Modifier
        </a>
        @endif
        @endcan
        @can('creer-factures')
        <form id="dup-facture-{{ $facture->id }}" method="POST" action="{{ route('factures.dupliquer', $facture) }}">
            @csrf
            <button type="button" class="btn-ghost"
                    onclick="confirmAction('dup-facture-{{ $facture->id }}', 'Dupliquer la facture', 'Une copie brouillon de cette facture sera créée.', 'Dupliquer')">
                <i class="bi bi-copy"></i>Dupliquer
            </button>
        </form>
        @endcan
        <a href="{{ route('factures.index') }}" class="btn-ghost">
            <i class="bi bi-arrow-left"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">

{{-- ── APERÇU FACTURE ─────────────────────────────────────── --}}
<div class="col-lg-8">
    <div class="card">
        <div class="card-body p-5">

            {{-- En-tête facture --}}
            <div class="row mb-5">
                <div class="col-7">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width:44px;height:44px;border-radius:10px;background:var(--green-600);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.1rem;">{{ mb_strtoupper(mb_substr($entreprise?->nom_entreprise ?? config('app.name'), 0, 1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:1rem;color:#0a1f0a;">{{ $entreprise?->nom_entreprise ?? config('app.name') }}</div>
                            <div style="font-size:.75rem;color:#6b8c6b;">{{ $entreprise?->slogan }}</div>
                        </div>
                    </div>
                    <div style="font-size:.78rem;color:#6b8c6b;line-height:1.7;margin-top:8px;">
                        {{ $entreprise?->adresse }}<br>
                        {{ $entreprise?->ville }}, {{ $entreprise?->pays }}<br>
                        {{ $entreprise?->telephone }}
                    </div>
                </div>
                <div class="col-5 text-end">
                    <div style="font-size:1.4rem;font-weight:800;color:var(--green-700);text-transform:uppercase;letter-spacing:.02em;">
                        {{ $facture->type === 'bordereau' ? 'Bordereau' : ucfirst($facture->type) }}
                    </div>
                    <div style="font-size:.9rem;font-weight:700;color:#1a2e1a;margin-top:4px;">{{ $facture->numero_facture }}</div>
                    <div style="font-size:.78rem;color:#6b8c6b;margin-top:6px;line-height:1.8;">
                        Date : {{ $facture->date_facture->format('d/m/Y') }}<br>
                        @if($facture->date_echeance)
                        Échéance : {{ $facture->date_echeance->format('d/m/Y') }}
                        @endif
                    </div>
                </div>
            </div>

            {{-- Client destinataire --}}
            <div class="p-4 rounded-3 mb-5" style="background:var(--green-50);border:1px solid var(--green-100);">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-600);margin-bottom:8px;">
                    Facturé à
                </div>
                <div style="font-weight:700;font-size:.95rem;color:#0a1f0a;">
                    {{ $facture->client->nom }} {{ $facture->client->prenom }}
                </div>
                @if($facture->client->email || $facture->client->telephone)
                <div style="font-size:.8rem;color:#4a6a4a;margin-top:3px;">
                    {{ $facture->client->email }}
                    @if($facture->client->email && $facture->client->telephone) · @endif
                    {{ $facture->client->telephone }}
                </div>
                @endif
                @if($facture->client->adresse)
                <div style="font-size:.8rem;color:#4a6a4a;margin-top:2px;">
                    {{ $facture->client->adresse }}, {{ $facture->client->ville }}
                </div>
                @endif
            </div>

            {{-- Tableau des lignes --}}
            <div class="table-responsive mb-4">
                <table class="table mb-0" style="border-collapse:separate;border-spacing:0;">
                    <thead>
                        <tr>
                            <th style="border-radius:8px 0 0 0;">Désignation</th>
                            <th class="text-center">Qté</th>
                            <th class="text-end">Prix unit. HT</th>
                            <th class="text-end" style="border-radius:0 8px 0 0;">Total HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($facture->details as $detail)
                        <tr>
                            <td>
                                <div style="font-weight:600;color:#1a2e1a;">{{ $detail->designation ?? $detail->produit->designation ?? '—' }}</div>
                                @if($detail->produit && $detail->produit->description)
                                <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;">{{ $detail->produit->description }}</div>
                                @endif
                            </td>
                            <td class="text-center" style="color:#4a6a4a;">{{ $detail->quantite }}</td>
                            <td class="text-end" style="color:#4a6a4a;">{{ number_format($detail->prix_unitaire, 0, ',', ' ') }}</td>
                            <td class="text-end fw-600" style="color:#1a2e1a;">{{ number_format($detail->montant_ligne, 0, ',', ' ') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end" style="color:#6b8c6b;font-size:.85rem;border-top:1px solid #e4ede4;">Sous-total HT</td>
                            <td class="text-end fw-600" style="border-top:1px solid #e4ede4;">{{ number_format($facture->montant_ht, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @if($facture->remise > 0)
                        <tr>
                            <td colspan="3" class="text-end" style="color:#dc2626;font-size:.85rem;">Remise (avant TVA)</td>
                            <td class="text-end" style="color:#dc2626;">− {{ number_format($facture->remise, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="3" class="text-end" style="color:#6b8c6b;font-size:.85rem;">TVA ({{ $facture->tva }}%)</td>
                            <td class="text-end" style="color:#6b8c6b;">{{ number_format($facture->montant_tva, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-700" style="font-size:1rem;padding-top:12px;border-top:2px solid var(--green-200);color:#0a1f0a;">
                                TOTAL TTC
                            </td>
                            <td class="text-end fw-800" style="font-size:1.1rem;padding-top:12px;border-top:2px solid var(--green-200);color:var(--green-700);">
                                {{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($facture->conditions_paiement)
            <div class="p-3 rounded-3 mb-3" style="background:#f8fdf8;border:1px solid #dcfce7;">
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--green-700);margin-bottom:4px;">Conditions de paiement</div>
                <div style="font-size:.83rem;color:#4a6a4a;">{{ $facture->conditions_paiement }}</div>
            </div>
            @endif

            @if($facture->notes)
            <div class="p-3 rounded-3 mb-3" style="background:#fffbeb;border:1px solid #fde68a;">
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#d97706;margin-bottom:4px;">Notes</div>
                <div style="font-size:.83rem;color:#4a6a4a;">{{ $facture->notes }}</div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── PANNEAU LATÉRAL ─────────────────────────────────────── --}}
<div class="col-lg-4">

    {{-- Changer le statut --}}
    @can('modifier-factures')
    @if($facture->statutsSuivants())
    <div class="card mb-4">
        <div class="card-header card-header-green">
            <i class="bi bi-arrow-repeat me-2" style="color:var(--green-600);"></i>Changer le statut
        </div>
        <div class="card-body p-4 d-flex flex-column gap-2">
            @php
                $statusConfig = [
                    'envoyée'   => ['icon'=>'bi-send',         'color'=>'#1e3a8a', 'bg'=>'#dbeafe'],
                    'payée'     => ['icon'=>'bi-check2-circle','color'=>'#14532d', 'bg'=>'#dcfce7'],
                    'annulée'   => ['icon'=>'bi-x-circle',     'color'=>'#7f1d1d', 'bg'=>'#fee2e2'],
                ];
            @endphp
            @foreach($statusConfig as $s => $cfg)
            @if(in_array($s, $facture->statutsSuivants(), true))
            <form method="POST" action="{{ route('factures.statut', $facture) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="statut" value="{{ $s }}">
                <button type="submit" class="w-100 d-flex align-items-center gap-2 py-2 px-3 rounded-3 border-0"
                        style="background:{{ $cfg['bg'] }};color:{{ $cfg['color'] }};font-weight:500;font-size:.85rem;transition:filter .2s;"
                        onmouseover="this.style.filter='brightness(.95)'" onmouseout="this.style.filter=''">
                    <i class="bi {{ $cfg['icon'] }}"></i>
                    Marquer <strong>{{ ucfirst($s) }}</strong>
                </button>
            </form>
            @endif
            @endforeach
        </div>
    </div>
    @endif
    @endcan

    {{-- Informations --}}
    <div class="card mb-4">
        <div class="card-header card-header-green">
            <i class="bi bi-info-circle me-2" style="color:var(--green-600);"></i>Informations
        </div>
        <div class="card-body p-4">
            @php
                $infos = [
                    ['label'=>'Créé par',    'val'=>$facture->user->name ?? '—'],
                    ['label'=>'Créé le',     'val'=>$facture->created_at->format('d/m/Y H:i')],
                    ['label'=>'Modifié le',  'val'=>$facture->updated_at->format('d/m/Y H:i')],
                    ['label'=>'Nb de lignes','val'=>$facture->details->count()],
                    ['label'=>'Client',      'val'=>($facture->client->code_client ?? '')],
                ];
            @endphp
            @foreach($infos as $info)
            <div class="d-flex justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                 style="border-color:#f0f5f0!important;">
                <span style="font-size:.8rem;color:#6b8c6b;">{{ $info['label'] }}</span>
                <span style="font-size:.8rem;font-weight:500;color:#1a2e1a;">{{ $info['val'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Zone dangereuse --}}
    @can('supprimer-factures')
    @if($facture->statut === 'brouillon')
    <div class="card" style="border-color:#fecaca;">
        <div class="card-header" style="background:#fff5f5;border-color:#fecaca;">
            <i class="bi bi-exclamation-triangle me-2" style="color:#dc2626;"></i>
            <span style="color:#dc2626;">Zone dangereuse</span>
        </div>
        <div class="card-body p-4">
            <p style="font-size:.8rem;color:#6b7280;margin-bottom:12px;">Cette action est irréversible.</p>
            <form id="del-facture-show-{{ $facture->id }}" method="POST" action="{{ route('factures.destroy', $facture) }}">
                @csrf @method('DELETE')
                <button type="button" class="w-100 btn btn-sm btn-danger"
                        onclick="confirmDelete('del-facture-show-{{ $facture->id }}', 'Supprimer définitivement cette facture ?')">
                    <i class="bi bi-trash me-2"></i>Supprimer la facture
                </button>
            </form>
        </div>
    </div>
    @endif
    @endcan

</div>
</div>
@endsection
