@extends('layouts.app')
@section('title', 'Nouveau Produit')
@section('breadcrumb', 'Produits / Nouveau')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-box-seam"></i></span>
        Nouveau Produit
    </h1>
    <a href="{{ route('produits.index') }}" class="btn-ghost">
        <i class="bi bi-arrow-left"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">
    <div class="card">
        <div class="card-header card-header-green">
            <i class="bi bi-tag me-2" style="color:var(--green-600);"></i>Informations du produit
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('produits.store') }}">
                @csrf
                <div class="row g-4">

                    {{-- Identification --}}
                    <div class="col-12">
                        <div class="section-title">Identification</div>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Désignation <span class="text-danger">*</span></label>
                                <input type="text" name="designation"
                                       class="form-control @error('designation') is-invalid @enderror"
                                       value="{{ old('designation') }}" required
                                       placeholder="Ex : Ordinateur portable HP 15">
                                @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Unité</label>
                                <select name="unite" class="form-select">
                                    @foreach(['pièce'=>'Pièce','kit'=>'Kit','rame'=>'Rame','forfait'=>'Forfait','heure'=>'Heure','session'=>'Session','lot'=>'Lot'] as $val=>$label)
                                    <option value="{{ $val }}" {{ old('unite','pièce') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Tarification --}}
                    <div class="col-12">
                        <div class="section-title">Tarification & Stock</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="prix_unitaire"
                                           class="form-control @error('prix_unitaire') is-invalid @enderror"
                                           value="{{ old('prix_unitaire') }}" step="1" min="0" required
                                           placeholder="0">
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                @error('prix_unitaire')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock initial</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-archive"></i></span>
                                    <input type="number" name="stock" class="form-control"
                                           value="{{ old('stock', 0) }}" min="0" placeholder="0">
                                </div>
                                <div style="font-size:.72rem;color:#6b8c6b;margin-top:4px;">Laisser à 0 pour les services et prestations.</div>
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Caractéristiques, spécifications techniques…">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn-green" style="padding:10px 24px;">
                            <i class="bi bi-check-lg"></i>Enregistrer le produit
                        </button>
                        <a href="{{ route('produits.index') }}" class="btn-ghost" style="padding:10px 20px;">Annuler</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
