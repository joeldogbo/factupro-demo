@extends('layouts.app')

@section('title', 'Nouvel utilisateur')
@section('breadcrumb', 'Utilisateurs / Nouveau')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-person-plus-fill"></i></span>
        Nouvel utilisateur
    </h1>
    <a href="{{ route('users.index') }}" class="btn-ghost">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header card-header-green">
                <i class="bi bi-person-fill me-2" style="color:var(--green-600);"></i>
                Informations du compte
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Prénom et nom" required>
                        </div>
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adresse email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="utilisateur@example.com" required>
                        </div>
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rôle <span class="text-danger">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">-- Choisir un rôle --</option>
                            @foreach($roles as $role)
                            <option value="{{ $role }}" @selected(old('role') === $role)>{{ ['admin' => 'Administrateur'][$role] ?? ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text text-muted" style="font-size:.78rem;">
                            <strong>Admin</strong> : accès total &middot;
                            <strong>Gestionnaire</strong> : créer/modifier &middot;
                            <strong>Lecteur</strong> : consultation seule
                        </div>
                    </div>

                    <hr class="my-4" style="border-color:#e8f5e9;">
                    <div class="section-title">Mot de passe</div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 caractères" required>
                            <button type="button" class="btn btn-ghost" onclick="togglePwd('password','eyeP')">
                                <i id="eyeP" class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" id="passwordConf"
                                   class="form-control" placeholder="Répéter le mot de passe" required>
                            <button type="button" class="btn btn-ghost" onclick="togglePwd('passwordConf','eyeC')">
                                <i id="eyeC" class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('users.index') }}" class="btn-ghost">Annuler</a>
                        <button type="submit" class="btn-green">
                            <i class="bi bi-person-check-fill"></i> Créer l'utilisateur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePwd(fieldId, eyeId) {
    const f = document.getElementById(fieldId);
    const e = document.getElementById(eyeId);
    if (f.type === 'password') {
        f.type = 'text';
        e.className = 'bi bi-eye-slash';
    } else {
        f.type = 'password';
        e.className = 'bi bi-eye';
    }
}
</script>
@endpush
