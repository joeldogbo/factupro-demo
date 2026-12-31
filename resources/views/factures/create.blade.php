@extends('layouts.app')
@section('title', 'Nouvelle Facture')
@section('breadcrumb', 'Factures / Nouvelle')

@push('styles')
<style>
.ligne-produit {
    border: 1px solid #e4ede4; border-radius: 10px;
    padding: 14px 16px; background: #fafdf8;
    position: relative; transition: border-color .2s;
}
.ligne-produit:hover { border-color: var(--green-300,#86efac); }
.remove-ligne {
    position: absolute; top: 10px; right: 10px;
    width: 26px; height: 26px; border-radius: 50%;
    background: #fee2e2; color: #dc2626; border: none;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; cursor: pointer; transition: all .2s;
}
.remove-ligne:hover { background: #dc2626; color: #fff; }
.recap-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f0f5f0; }
.recap-row:last-child { border-bottom: none; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-plus-circle"></i></span>
        Nouvelle Facture
    </h1>
    <a href="{{ route('factures.index') }}" class="btn-ghost">
        <i class="bi bi-arrow-left"></i>Retour
    </a>
</div>

<form method="POST" action="{{ route('factures.store') }}" id="factureForm">
@csrf
<div class="row g-4">

{{-- ── COLONNE GAUCHE ──────────────────────────────────────── --}}
<div class="col-lg-8">

    {{-- Informations générales --}}
    <div class="card mb-4">
        <div class="card-header card-header-green">
            <i class="bi bi-info-circle me-2" style="color:var(--green-600);"></i>Informations générales
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Type de document <span class="text-danger">*</span></label>
                    <select name="type" id="type" class="form-select">
                        <option value="vente"     {{ old('type','vente')==='vente'     ?'selected':'' }}>Facture de vente</option>
                        <option value="proforma"  {{ old('type')==='proforma'           ?'selected':'' }}>Facture proforma</option>
                        <option value="bordereau" {{ old('type')==='bordereau'          ?'selected':'' }}>Bordereau de livraison</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date_facture"
                           class="form-control @error('date_facture') is-invalid @enderror"
                           value="{{ old('date_facture', date('Y-m-d')) }}" required>
                    @error('date_facture')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date d'échéance</label>
                    <input type="date" name="date_echeance" class="form-control"
                           value="{{ old('date_echeance') }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Client --}}
    <div class="card mb-4">
        <div class="card-header card-header-green">
            <i class="bi bi-person me-2" style="color:var(--green-600);"></i>Client
        </div>
        <div class="card-body p-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Sélectionner un client <span class="text-danger">*</span></label>
                    <select name="client_id" id="client_id"
                            class="form-select @error('client_id') is-invalid @enderror" required>
                        <option value="">— Choisir un client —</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->code_client }} — {{ $client->nom }} {{ $client->prenom }}
                        </option>
                        @endforeach
                    </select>
                    @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <a href="{{ route('clients.create') }}" class="btn-green-outline w-100" target="_blank"
                       style="justify-content:center;">
                        <i class="bi bi-person-plus"></i>Nouveau client
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Lignes produits --}}
    <div class="card mb-4">
        <div class="card-header card-header-green d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-ul me-2" style="color:var(--green-600);"></i>Produits / Services</span>
            <button type="button" class="btn-green" id="addLigne" style="font-size:.8rem;padding:6px 12px;">
                <i class="bi bi-plus-lg"></i>Ajouter une ligne
            </button>
        </div>
        <div class="card-body p-4">
            <div id="lignesContainer">
                <div class="ligne-produit mb-3" id="ligne-0">
                    <button type="button" class="remove-ligne d-none" onclick="removeLigne(this)" title="Supprimer">
                        <i class="bi bi-x"></i>
                    </button>
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label" style="font-size:.78rem;">Produit / Service <span class="text-danger">*</span></label>
                            <select name="produit_id[]" class="form-select form-select-sm produit-select"
                                    onchange="fillPrix(this)" required>
                                <option value="">— Choisir —</option>
                                @foreach($produits as $produit)
                                <option value="{{ $produit->id }}"
                                        data-prix="{{ $produit->prix_unitaire }}"
                                        data-stock="{{ $produit->gereStock() ? $produit->stock : -1 }}"
                                        data-unite="{{ $produit->unite }}">
                                    {{ $produit->designation }}
                                    @if($produit->gereStock())
                                        — Stock : {{ $produit->stock }}
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <div class="stock-info mt-1" style="font-size:.72rem;display:none;"></div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" style="font-size:.78rem;">Qté <span class="text-danger">*</span></label>
                            <input type="number" name="quantite[]" max="9999" class="form-control form-control-sm qte-input"
                                   value="1" min="1" required onchange="calcLigne(this)">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" style="font-size:.78rem;">Prix unit. (FCFA)</label>
                            <input type="number" name="prix_unitaire[]" class="form-control form-control-sm prix-input"
                                   value="0" min="0" onchange="calcLigne(this)">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label" style="font-size:.78rem;">Total ligne</label>
                            <input type="text" class="form-control form-control-sm total-ligne fw-600" value="0" readonly
                                   style="background:var(--green-50);color:var(--green-800);border-color:var(--green-200);">
                        </div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-12">
                            <input type="text" name="description[]" maxlength="255" class="form-control form-control-sm"
                                   placeholder="Description ou note pour cette ligne (optionnel)…">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    <div class="card">
        <div class="card-header card-header-green">
            <i class="bi bi-chat-text me-2" style="color:var(--green-600);"></i>Notes & Conditions
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Notes (visibles sur la facture)</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Ex : Merci pour votre confiance…">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Conditions de paiement</label>
                    <textarea name="conditions_paiement" class="form-control" rows="2"
                              placeholder="Ex : Paiement à 30 jours, virement bancaire…">{{ old('conditions_paiement') }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── COLONNE DROITE — RÉCAPITULATIF ─────────────────────── --}}
<div class="col-lg-4">
    <div class="card" style="position:sticky;top:80px;">
        <div class="card-header card-header-green">
            <i class="bi bi-calculator me-2" style="color:var(--green-600);"></i>Récapitulatif
        </div>
        <div class="card-body p-4">

            <div class="recap-row">
                <span style="font-size:.85rem;color:#6b8c6b;">Sous-total HT</span>
                <span id="display-ht" class="fw-600" style="color:#1a2e1a;">0 FCFA</span>
            </div>

            <div class="recap-row align-items-start" style="flex-direction:column;gap:6px;">
                <div class="d-flex justify-content-between w-100">
                    <label for="taux_tva" style="font-size:.85rem;color:#6b8c6b;margin:0;">TVA (%)</label>
                    <div class="d-flex align-items-center gap-1">
                        <input type="number" name="taux_tva" id="taux_tva" class="form-control form-control-sm"
                               style="width:65px;text-align:right;" value="{{ old('taux_tva', 18) }}"
                               min="0" max="100" step="0.5" onchange="recalcTotal()">
                        <span style="font-size:.82rem;color:#6b8c6b;">%</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between w-100">
                    <span style="font-size:.82rem;color:#b8d4b8;">Montant TVA</span>
                    <span id="display-tva" style="font-size:.82rem;color:#6b8c6b;">0 FCFA</span>
                </div>
            </div>

            <div class="recap-row align-items-start" style="flex-direction:column;gap:6px;">
                <div class="d-flex justify-content-between w-100">
                    <label for="remise" style="font-size:.85rem;color:#6b8c6b;margin:0;">Remise (avant TVA)</label>
                    <div class="d-flex align-items-center gap-1">
                        <input type="number" name="remise" id="remise" class="form-control form-control-sm"
                               style="width:90px;text-align:right;" value="{{ old('remise', 0) }}"
                               min="0" step="1" onchange="recalcTotal()">
                        <span style="font-size:.75rem;color:#6b8c6b;">FCFA</span>
                    </div>
                </div>
            </div>

            <div style="padding:14px 0 4px;border-top:2px solid var(--green-200);margin-top:4px;">
                <div class="d-flex justify-content-between align-items-center">
                    <span style="font-weight:700;font-size:1rem;color:#1a2e1a;">Total TTC</span>
                    <span id="display-ttc" style="font-weight:800;font-size:1.2rem;color:var(--green-700);">0 FCFA</span>
                </div>
            </div>

            {{-- Champs cachés --}}
        </div>
        <div class="card-footer bg-white p-4 pt-0 border-0">
            <button type="submit" class="btn-green w-100" style="justify-content:center;padding:12px;font-size:.925rem;">
                <i class="bi bi-check-lg"></i>Créer la facture
            </button>
            <a href="{{ route('factures.index') }}" class="btn-ghost w-100 mt-2" style="justify-content:center;">Annuler</a>
        </div>
    </div>
</div>

</div>
</form>
@endsection

@push('scripts')
<script>
let ligneCount = 1;

document.getElementById('addLigne').addEventListener('click', function() {
    const tpl = document.getElementById('ligne-0').cloneNode(true);
    tpl.id = 'ligne-' + ligneCount++;
    tpl.querySelectorAll('select,input').forEach(el => {
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
        else if (el.classList.contains('total-ligne')) el.value = '0';
        else if (el.type === 'number') el.value = el.name.includes('quantite') ? '1' : '0';
        else el.value = '';
    });
    tpl.querySelector('.remove-ligne').classList.remove('d-none');
    const si = tpl.querySelector('.stock-info');
    if (si) { si.style.display = 'none'; si.innerHTML = ''; }
    document.getElementById('lignesContainer').appendChild(tpl);
    recalcTotal();
});

function removeLigne(btn) {
    btn.closest('.ligne-produit').remove();
    recalcTotal();
}
function fillPrix(select) {
    const opt   = select.options[select.selectedIndex];
    const row   = select.closest('.ligne-produit');
    row.querySelector('.prix-input').value = opt.dataset.prix || 0;
    const info  = row.querySelector('.stock-info');
    if (!opt.value) { info.style.display = 'none'; calcLigne(select); return; }
    const stock = parseInt(opt.dataset.stock ?? -1);
    if (stock < 0) { info.style.display = 'none'; }
    else {
        const color = stock === 0 ? '#dc2626' : stock <= 5 ? '#d97706' : '#16a34a';
        const label = stock === 0 ? 'Rupture de stock' : `Stock disponible : ${stock}`;
        info.innerHTML = `<span style="color:${color};font-weight:600;">${label}</span>`;
        info.style.display = 'block';
    }
    calcLigne(select);
}
function calcLigne(el) {
    const row  = el.closest('.ligne-produit');
    const qte  = parseFloat(row.querySelector('.qte-input').value)  || 0;
    const prix = parseFloat(row.querySelector('.prix-input').value) || 0;
    row.querySelector('.total-ligne').value = Math.round(qte * prix).toLocaleString('fr-FR');
    recalcTotal();
}
function recalcTotal() {
    let ht = 0;
    document.querySelectorAll('.ligne-produit').forEach(row => {
        ht += (parseFloat(row.querySelector('.qte-input').value)||0)
            * (parseFloat(row.querySelector('.prix-input').value)||0);
    });
    const tva    = parseFloat(document.getElementById('taux_tva').value) || 0;
    const remise = parseFloat(document.getElementById('remise').value)   || 0;
    const net = ht - Math.min(remise, ht);
    const mTva   = net * tva / 100;
    const ttc    = net + mTva;
    const fmt    = n => Math.round(n).toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('display-ht').textContent  = fmt(ht);
    document.getElementById('display-tva').textContent = fmt(mTva);
    document.getElementById('display-ttc').textContent = fmt(ttc);
}
</script>
@endpush
