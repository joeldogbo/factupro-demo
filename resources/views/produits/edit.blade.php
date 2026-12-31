@extends('layouts.app')
@section('title', 'Modifier — '.$produit->designation)
@section('breadcrumb', 'Produits / Modifier')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-pencil-square"></i></span>
        Modifier : {{ $produit->designation }}
    </h1>
    <a href="{{ route('produits.index') }}" class="btn-ghost">
        <i class="bi bi-arrow-left"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">
    <div class="card">
        <div class="card-header card-header-green">
            <i class="bi bi-tag me-2" style="color:var(--green-600);"></i>Modifier le produit
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('produits.update', $produit) }}">
                @csrf @method('PUT')
                <div class="row g-4">

                    <div class="col-12">
                        <div class="section-title">Identification</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Code Produit</label>
                                <input type="text" class="form-control" value="{{ $produit->code_produit }}"
                                       disabled style="background:#f4f7f4;color:#6b8c6b;">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Désignation <span class="text-danger">*</span></label>
                                <input type="text" name="designation"
                                       class="form-control @error('designation') is-invalid @enderror"
                                       value="{{ old('designation', $produit->designation) }}" required>
                                @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="section-title">Tarification & Stock</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="prix_unitaire"
                                           class="form-control @error('prix_unitaire') is-invalid @enderror"
                                           value="{{ old('prix_unitaire', $produit->prix_unitaire) }}" step="1" min="0" required>
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                @error('prix_unitaire')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Unité</label>
                                <select name="unite" class="form-select">
                                    @foreach(['pièce'=>'Pièce','kit'=>'Kit','rame'=>'Rame','forfait'=>'Forfait','heure'=>'Heure','session'=>'Session','lot'=>'Lot'] as $val=>$label)
                                    <option value="{{ $val }}" {{ old('unite', $produit->unite) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stock</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-archive"></i></span>
                                    <input type="number" name="stock" class="form-control"
                                           value="{{ old('stock', $produit->stock) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $produit->description) }}</textarea>
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn-green" style="padding:10px 24px;">
                            <i class="bi bi-check-lg"></i>Mettre à jour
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
