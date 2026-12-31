@extends('layouts.app')

@section('title', 'Mon profil')
@section('breadcrumb', 'Mon profil')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-person-gear"></i></span>
        Mon profil
    </h1>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-7">

        {{-- Informations personnelles --}}
        <div class="card mb-4">
            <div class="card-header card-header-green">
                <i class="bi bi-person me-2" style="color:var(--green-600);"></i>
                Informations personnelles
            </div>
            <div class="card-body p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Changer le mot de passe --}}
        <div class="card mb-4">
            <div class="card-header card-header-green">
                <i class="bi bi-lock me-2" style="color:var(--green-600);"></i>
                Changer le mot de passe
            </div>
            <div class="card-body p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Supprimer le compte --}}
        <div class="card" style="border-color:#fecaca;">
            <div class="card-header" style="background:#fff5f5;border-color:#fecaca;color:#7f1d1d;">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Zone dangereuse
            </div>
            <div class="card-body p-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>
@endsection
