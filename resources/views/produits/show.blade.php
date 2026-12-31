@extends('layouts.app')

@section('title', $produit->designation)
@section('breadcrumb', 'Produits / '.$produit->designation)

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <h1 class="page-title mb-0">
            <span class="title-icon"><i class="bi bi-box-seam"></i></span>
            {{ $produit->designation }}
        </h1>
        @if($produit->categorie)
            <span class="badge" style="background:{{ $produit->categorie->couleur ?? '#dcfce7' }}22;color:{{ $produit->categorie->couleur ?? '#14532d' }};border:1px solid {{ $produit->categorie->couleur ?? '#86efac' }}44;font-size:.75rem;padding:4px 12px;">
                {{ $produit->categorie->nom }}
            </span>
        @endif
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('produits.edit', $produit) }}" class="btn-ghost" style="color:#d97706;border-color:#fde68a;">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <a href="{{ route('produits.index') }}" class="btn-ghost">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- ── FICHE PRODUIT ─────────────────────────────────────── --}}
    <div class="col-lg-4">

        {{-- Informations principales --}}
        <div class="card mb-4">
            <div class="card-header card-header-green">
                <i class="bi bi-info-circle me-2" style="color:var(--green-600);"></i>Informations
            </div>
            <div class="card-body p-4">
                {{-- Icône produit --}}
                <div class="text-center mb-4">
                    <div style="width:72px;height:72px;border-radius:16px;background:var(--green-100);
                                color:var(--green-700);display:flex;align-items:center;justify-content:center;
                                font-size:2rem;margin:0 auto 12px;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div style="font-weight:700;font-size:1rem;color:#0a1f0a;">{{ $produit->designation }}</div>
                    <div style="font-size:.75rem;color:#6b8c6b;margin-top:2px;" class="badge-code">
                        {{ $produit->code_produit }}
                    </div>
                </div>

                @php
                    $rows = [
                        ['label' => 'Prix unitaire', 'val' => number_format($produit->prix_unitaire, 0, ',', ' ').' FCFA', 'bold' => true, 'color' => 'var(--green-700)'],
                        ['label' => 'Unité',         'val' => ucfirst($produit->unite ?? 'pièce')],
                        ['label' => 'Catégorie',     'val' => $produit->categorie?->nom ?? '—'],
                    ];
                @endphp

                @foreach($rows as $row)
                <div class="d-flex justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                     style="border-color:#f0f5f0!important;">
                    <span style="font-size:.82rem;color:#6b8c6b;">{{ $row['label'] }}</span>
                    <span style="font-size:.82rem;font-weight:{{ $row['bold'] ?? false ? '700' : '500' }};color:{{ $row['color'] ?? '#1a2e1a' }};">
                        {{ $row['val'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Stock --}}
        <div class="card mb-4">
            <div class="card-header card-header-green">
                <i class="bi bi-boxes me-2" style="color:var(--green-600);"></i>Stock
            </div>
            <div class="card-body p-4 text-center">
                @php
                    $stock = $produit->stock ?? 0;
                    if ($stock <= 5)       { $sc = '#dc2626'; $sb = '#fee2e2'; $sl = 'Critique'; $si = 'bi-exclamation-triangle-fill'; }
                    elseif ($stock <= 20)  { $sc = '#d97706'; $sb = '#fef3c7'; $sl = 'Faible';   $si = 'bi-dash-circle-fill'; }
                    else                   { $sc = '#16a34a'; $sb = '#dcfce7'; $sl = 'Normal';   $si = 'bi-check-circle-fill'; }
                @endphp
                <div style="width:80px;height:80px;border-radius:50%;background:{{ $sb }};
                            border:3px solid {{ $sc }};display:flex;flex-direction:column;
                            align-items:center;justify-content:center;margin:0 auto 12px;">
                    <div style="font-size:1.5rem;font-weight:800;color:{{ $sc }};line-height:1;">{{ $stock }}</div>
                    <div style="font-size:.6rem;color:{{ $sc }};text-transform:uppercase;letter-spacing:.04em;">en stock</div>
                </div>
                <div style="font-size:.82rem;font-weight:600;color:{{ $sc }};">
                    <i class="bi {{ $si }} me-1"></i>{{ $sl }}
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($produit->description)
        <div class="card">
            <div class="card-header card-header-green">
                <i class="bi bi-text-left me-2" style="color:var(--green-600);"></i>Description
            </div>
            <div class="card-body p-4">
                <p style="font-size:.875rem;color:#4b6b4b;line-height:1.7;margin:0;">{{ $produit->description }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- ── HISTORIQUE FACTURES ────────────────────────────────── --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-receipt me-2 text-success"></i>Apparaît dans les factures</span>
                <span style="font-size:.78rem;color:#6b8c6b;font-weight:400;">
                    {{ $produit->detailsFacture->count() }} ligne(s)
                </span>
            </div>

            @if($produit->detailsFacture->isEmpty())
            <div class="text-center py-5" style="color:#9cad9c;">
                <i class="bi bi-receipt display-5 d-block mb-3"></i>
                <div style="font-size:.9rem;font-weight:500;">Aucune facture</div>
                <div style="font-size:.82rem;margin-top:4px;">Ce produit n'a pas encore été utilisé dans une facture.</div>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>N° Facture</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th class="text-center">Qté</th>
                            <th class="text-end">Prix unit.</th>
                            <th class="text-end">Total ligne</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produit->detailsFacture->sortByDesc(fn($d) => $d->facture?->date_facture)->take(30) as $detail)
                        @if($detail->facture)
                        @php
                            $sc = ['payée'=>'badge-payee','envoyée'=>'badge-envoyee','brouillon'=>'badge-brouillon','annulée'=>'badge-annulee'][$detail->facture->statut] ?? 'badge-brouillon';
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('factures.show', $detail->facture) }}"
                                   class="text-decoration-none fw-600" style="color:var(--green-700);">
                                    {{ $detail->facture->numero_facture }}
                                </a>
                            </td>
                            <td style="font-size:.82rem;color:#6b8c6b;">{{ $detail->facture->date_facture->format('d/m/Y') }}</td>
                            <td style="font-size:.875rem;">{{ $detail->facture->client?->nom ?? '—' }}</td>
                            <td class="text-center" style="font-weight:500;">{{ $detail->quantite }}</td>
                            <td class="text-end" style="font-size:.82rem;color:#4b6b4b;">
                                {{ number_format($detail->prix_unitaire, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="text-end fw-600" style="color:#1a2e1a;">
                                {{ number_format($detail->montant_ligne, 0, ',', ' ') }} FCFA
                            </td>
                            <td><span class="badge {{ $sc }}">{{ ucfirst($detail->facture->statut) }}</span></td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fdf8;">
                            <td colspan="3" style="font-size:.82rem;color:#6b8c6b;font-weight:600;">Total vendu</td>
                            <td class="text-center fw-600">{{ $produit->detailsFacture->sum('quantite') }}</td>
                            <td></td>
                            <td class="text-end fw-700" style="color:var(--green-700);">
                                {{ number_format($produit->detailsFacture->sum('montant_ligne'), 0, ',', ' ') }} FCFA
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection
