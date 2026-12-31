<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 10.5px;
        color: #1a2e1a;
        background: #fff;
    }

    /* ── PAGE LAYOUT ── */
    .page { padding: 28px 32px; }

    /* ── HEADER ── */
    .header-table { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
    .company-block { vertical-align: top; width: 55%; }
    .invoice-block { vertical-align: top; width: 45%; text-align: right; }

    .company-name {
        font-size: 22px; font-weight: 700; color: #15803d;
        letter-spacing: -0.3px; line-height: 1.1;
    }
    .company-slogan { font-size: 9px; color: #6b8c6b; margin-top: 3px; }
    .company-meta   { font-size: 9px; color: #4b6b4b; margin-top: 10px; line-height: 1.7; }
    .company-meta strong { color: #1a2e1a; }

    .invoice-label {
        font-size: 26px; font-weight: 800; color: #052e16;
        text-transform: uppercase; letter-spacing: 1px;
    }
    .invoice-num {
        font-size: 14px; font-weight: 700; color: #15803d;
        margin-top: 4px;
    }
    .invoice-type-badge {
        display: inline-block; margin-top: 6px;
        background: #dcfce7; color: #14532d;
        font-size: 8.5px; font-weight: 700; text-transform: uppercase;
        padding: 3px 10px; border-radius: 99px; letter-spacing: .04em;
    }

    /* ── SEPARATOR ── */
    .sep {
        border: none; border-top: 2px solid #15803d;
        margin: 0 0 22px;
    }
    .sep-thin {
        border: none; border-top: 1px solid #e4ede4;
        margin: 16px 0;
    }

    /* ── META ROW (dates + statut) ── */
    .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
    .meta-cell {
        width: 25%; padding: 10px 14px; background: #f8fdf8;
        border: 1px solid #e4ede4; border-radius: 0;
    }
    .meta-cell:first-child { border-radius: 8px 0 0 8px; }
    .meta-cell:last-child  { border-radius: 0 8px 8px 0; }
    .meta-label { font-size: 8px; color: #6b8c6b; text-transform: uppercase;
                  letter-spacing: .06em; margin-bottom: 3px; }
    .meta-value { font-size: 11px; font-weight: 600; color: #0a1f0a; }

    .statut-payee     { color: #14532d; background: #dcfce7; padding: 2px 8px; border-radius: 99px; font-size:9.5px; }
    .statut-envoyee   { color: #1e3a8a; background: #dbeafe; padding: 2px 8px; border-radius: 99px; font-size:9.5px; }
    .statut-brouillon { color: #374151; background: #f3f4f6; padding: 2px 8px; border-radius: 99px; font-size:9.5px; }
    .statut-annulee   { color: #7f1d1d; background: #fee2e2; padding: 2px 8px; border-radius: 99px; font-size:9.5px; }

    /* ── PARTIES (émetteur / destinataire) ── */
    .parties-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    .party-cell { width: 48%; vertical-align: top; }
    .party-spacer { width: 4%; }
    .party-label {
        font-size: 8px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .08em; color: #15803d; margin-bottom: 8px;
        padding-bottom: 5px; border-bottom: 1px solid #dcfce7;
    }
    .party-name  { font-size: 13px; font-weight: 700; color: #0a1f0a; margin-bottom: 4px; }
    .party-info  { font-size: 9.5px; color: #4b6b4b; line-height: 1.7; }

    /* ── ITEMS TABLE ── */
    .items-table {
        width: 100%; border-collapse: collapse; margin-bottom: 20px;
    }
    .items-table thead tr {
        background: #052e16; color: #fff;
    }
    .items-table thead th {
        padding: 9px 12px; font-size: 8.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: .06em;
    }
    .items-table thead th:first-child { border-radius: 8px 0 0 8px; }
    .items-table thead th:last-child  { border-radius: 0 8px 8px 0; }
    .items-table tbody tr:nth-child(even) td { background: #f8fdf8; }
    .items-table tbody td {
        padding: 9px 12px; font-size: 10px;
        border-bottom: 1px solid #f0f5f0; color: #1a2e1a;
        vertical-align: middle;
    }
    .items-table tbody td.designation { font-weight: 500; }
    .items-table tbody td.number { text-align: right; }
    .items-table tfoot tr { font-weight: 700; }

    /* ── TOTALS ── */
    .totals-table { width: 260px; border-collapse: collapse; margin-left: auto; margin-bottom: 24px; }
    .totals-table td { padding: 6px 12px; font-size: 10.5px; }
    .totals-table .row-label { color: #4b6b4b; text-align: left; }
    .totals-table .row-value { text-align: right; font-weight: 600; }
    .totals-table .row-tva { border-top: 1px dashed #e4ede4; border-bottom: 1px dashed #e4ede4; }
    .totals-table .row-ttc td {
        background: #052e16; color: #fff;
        font-size: 12px; font-weight: 800;
        border-radius: 0;
    }
    .totals-table .row-ttc td:first-child { border-radius: 8px 0 0 8px; }
    .totals-table .row-ttc td:last-child  { border-radius: 0 8px 8px 0; }

    /* ── NOTES ── */
    .notes-box {
        background: #f8fdf8; border: 1px solid #dcfce7;
        border-radius: 8px; padding: 12px 16px; margin-bottom: 24px;
    }
    .notes-title { font-size: 8.5px; font-weight: 700; text-transform: uppercase;
                   letter-spacing: .07em; color: #15803d; margin-bottom: 6px; }
    .notes-text  { font-size: 9.5px; color: #2d4a2d; line-height: 1.6; }

    /* ── FOOTER ── */
    .footer {
        border-top: 1px solid #e4ede4; padding-top: 14px;
        text-align: center; font-size: 8.5px; color: #9cad9c; line-height: 1.7;
    }
    .footer strong { color: #4b6b4b; }

    /* text helpers */
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .text-green { color: #15803d; }
    .fw-bold { font-weight: 700; }
</style>
</head>
<body>
@php
    $nomEntreprise = $entreprise?->nom_entreprise ?? config('app.name');

    $fmt = fn (float|string|null $n): string => number_format((float) ($n ?? 0), 0, ',', ' ');

    $statutClass = match($facture->statut) {
        'payée'     => 'statut-payee',
        'envoyée'   => 'statut-envoyee',
        'brouillon' => 'statut-brouillon',
        'annulée'   => 'statut-annulee',
        default     => 'statut-brouillon',
    };
    $statutLabel = match($facture->statut) {
        'payée'     => 'Payée',
        'envoyée'   => 'Envoyée',
        'brouillon' => 'Brouillon',
        'annulée'   => 'Annulée',
        default     => ucfirst($facture->statut),
    };
@endphp
<div class="page">

    {{-- ══ EN-TÊTE ══ --}}
    <table class="header-table">
        <tr>
            <td class="company-block">
                <div class="company-name">{{ $nomEntreprise }}</div>
                @if($entreprise?->slogan)
                    <div class="company-slogan">{{ $entreprise->slogan }}</div>
                @endif
                <div class="company-meta">
                    @if($entreprise?->adresse)
                        <strong>Adresse&nbsp;:</strong> {{ $entreprise->adresse }}@if($entreprise?->ville), {{ $entreprise->ville }}@endif<br>
                    @endif
                    @if($entreprise?->telephone)
                        <strong>Tél.&nbsp;:</strong> {{ $entreprise->telephone }}
                        @if($entreprise?->telephone2) / {{ $entreprise->telephone2 }}@endif<br>
                    @endif
                    @if($entreprise?->email)
                        <strong>Email&nbsp;:</strong> {{ $entreprise->email }}<br>
                    @endif
                    @if($entreprise?->rccm)
                        <strong>RCCM&nbsp;:</strong> {{ $entreprise->rccm }}&emsp;
                    @endif
                    @if($entreprise?->nif)
                        <strong>NIF&nbsp;:</strong> {{ $entreprise->nif }}
                    @endif
                </div>
            </td>
            <td class="invoice-block">
                <div class="invoice-label">Facture</div>
                <div class="invoice-num">{{ $facture->numero_facture }}</div>
                <div>
                    <span class="invoice-type-badge">{{ $facture->label_type }}</span>
                </div>
            </td>
        </tr>
    </table>

    <hr class="sep">

    {{-- ══ MÉTA DATES ══ --}}
    <table class="meta-table">
        <tr>
            <td class="meta-cell">
                <div class="meta-label">Date d'émission</div>
                <div class="meta-value">{{ $facture->date_facture->format('d/m/Y') }}</div>
            </td>
            <td class="meta-cell" style="border-left:none;">
                <div class="meta-label">Date d'échéance</div>
                <div class="meta-value">{{ $facture->date_echeance ? $facture->date_echeance->format('d/m/Y') : '—' }}</div>
            </td>
            <td class="meta-cell" style="border-left:none;">
                <div class="meta-label">Statut</div>
                <div class="meta-value">
                    <span class="{{ $statutClass }}">{{ $statutLabel }}</span>
                </div>
            </td>
            <td class="meta-cell" style="border-left:none;">
                <div class="meta-label">Établi par</div>
                <div class="meta-value">{{ $facture->user?->name ?? '—' }}</div>
            </td>
        </tr>
    </table>

    {{-- ══ ÉMETTEUR / DESTINATAIRE ══ --}}
    <table class="parties-table">
        <tr>
            <td class="party-cell">
                <div class="party-label">De</div>
                <div class="party-name">{{ $nomEntreprise }}</div>
                <div class="party-info">
                    {{ $entreprise?->adresse ?? '' }}@if($entreprise?->ville), {{ $entreprise->ville }}@endif<br>
                    {{ $entreprise?->pays ?? 'Guinée' }}
                </div>
            </td>
            <td class="party-spacer"></td>
            <td class="party-cell" style="text-align:right;">
                <div class="party-label" style="border-color:#dcfce7;text-align:right;">Facturé à</div>
                <div class="party-name">{{ $facture->client->nom_complet }}</div>
                <div class="party-info">
                    @if($facture->client->adresse){{ $facture->client->adresse }}<br>@endif
                    @if($facture->client->ville){{ $facture->client->ville }}<br>@endif
                    @if($facture->client->telephone)<strong>Tél.&nbsp;:</strong> {{ $facture->client->telephone }}<br>@endif
                    @if($facture->client->email){{ $facture->client->email }}<br>@endif
                </div>
            </td>
        </tr>
    </table>

    {{-- ══ LIGNES ══ --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:4%;text-align:center;">#</th>
                <th style="width:50%;">Désignation</th>
                <th style="width:10%;text-align:right;">Qté</th>
                <th style="width:16%;text-align:right;">Prix unit. (FCFA)</th>
                <th style="width:20%;text-align:right;">Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facture->details as $i => $ligne)
            <tr>
                <td style="text-align:center;color:#9cad9c;">{{ $i + 1 }}</td>
                <td class="designation">{{ $ligne->designation }}</td>
                <td class="number">{{ $ligne->quantite }}</td>
                <td class="number">{{ $fmt($ligne->prix_unitaire) }}</td>
                <td class="number fw-bold">{{ $fmt($ligne->montant_ligne) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══ TOTAUX ══ --}}
    <table class="totals-table">
        <tr>
            <td class="row-label">Sous-total HT</td>
            <td class="row-value">{{ $fmt($facture->montant_ht) }} FCFA</td>
        </tr>
        @if($facture->remise > 0)
        <tr>
            <td class="row-label">Remise (avant TVA)</td>
            <td class="row-value" style="color:#dc2626;">— {{ $fmt($facture->remise) }} FCFA</td>
        </tr>
        @endif
        <tr class="row-tva">
            <td class="row-label">TVA ({{ number_format($facture->tva, 0) }}%)</td>
            <td class="row-value">{{ $fmt($facture->montant_tva) }} FCFA</td>
        </tr>
        <tr class="row-ttc">
            <td style="padding:10px 14px;">Total TTC</td>
            <td style="padding:10px 14px;text-align:right;">{{ $fmt($facture->montant_ttc) }} FCFA</td>
        </tr>
    </table>

    {{-- ══ NOTES ══ --}}
    @if($facture->notes)
    <div class="notes-box">
        <div class="notes-title">Notes</div>
        <div class="notes-text">{{ $facture->notes }}</div>
    </div>
    @endif

    {{-- ══ CONDITIONS ══ --}}
    @php $conditions = $facture->conditions_paiement ?? $entreprise?->conditions_paiement; @endphp
    @if($conditions)
    <div class="notes-box" style="background:#fffbeb;border-color:#fde68a;">
        <div class="notes-title" style="color:#92400e;">Conditions de paiement</div>
        <div class="notes-text" style="color:#78350f;">{{ $conditions }}</div>
    </div>
    @endif

    {{-- ══ PIED DE PAGE ══ --}}
    <div class="footer">
        @if($entreprise?->mentions_facture)
            {{ $entreprise->mentions_facture }}<br>
        @endif
        <strong>{{ $nomEntreprise }}</strong>
        @if($entreprise?->adresse) · {{ $entreprise->adresse }}@if($entreprise?->ville), {{ $entreprise->ville }}@endif @endif
        @if($entreprise?->telephone) · Tél. {{ $entreprise->telephone }} @endif
        @if($entreprise?->email) · {{ $entreprise->email }} @endif
        @if($entreprise?->rccm) <br>RCCM {{ $entreprise->rccm }} @endif
        @if($entreprise?->nif) · NIF {{ $entreprise->nif }} @endif
    </div>

</div>
</body>
</html>
