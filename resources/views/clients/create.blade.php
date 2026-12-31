@extends('layouts.app')
@section('title', 'Nouveau Client')
@section('breadcrumb', 'Clients / Nouveau')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-person-plus"></i></span>
        Nouveau Client
    </h1>
    <a href="{{ route('clients.index') }}" class="btn-ghost">
        <i class="bi bi-arrow-left"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">
    <div class="card">
        <div class="card-header card-header-green">
            <i class="bi bi-person-vcard me-2" style="color:var(--green-600);"></i>Informations du client
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('clients.store') }}">
                @csrf
                <div class="row g-4">

                    {{-- Identité --}}
                    <div class="col-12">
                        <div class="section-title">Identité</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom"
                                       class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom') }}" required placeholder="Ex : KONE">
                                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom"
                                       class="form-control @error('prenom') is-invalid @enderror"
                                       value="{{ old('prenom') }}" placeholder="Ex : Amadou">
                                @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Contact --}}
                    <div class="col-12">
                        <div class="section-title">Contact</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                    <input type="text" name="telephone"
                                           class="form-control @error('telephone') is-invalid @enderror"
                                           value="{{ old('telephone') }}" placeholder="+225 07 00 00 00 00">
                                </div>
                                @error('telephone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" placeholder="client@example.com">
                                </div>
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Adresse --}}
                    <div class="col-12">
                        <div class="section-title">Localisation</div>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Adresse</label>
                                <textarea name="adresse"
                                          class="form-control @error('adresse') is-invalid @enderror"
                                          rows="2" placeholder="Ex : Cocody Angré, 7ème tranche">{{ old('adresse') }}</textarea>
                                @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ville</label>
                                <input type="text" name="ville"
                                       class="form-control @error('ville') is-invalid @enderror"
                                       value="{{ old('ville') }}" placeholder="Ex : Abidjan">
                                @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn-green" style="padding:10px 24px;">
                            <i class="bi bi-check-lg"></i>Enregistrer le client
                        </button>
                        <a href="{{ route('clients.index') }}" class="btn-ghost" style="padding:10px 20px;">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
