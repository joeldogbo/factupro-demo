<x-guest-layout>

    <h2>Connexion</h2>
    <p class="subtitle">Entrez vos identifiants pour accéder à votre espace</p>

    @if(session('status'))
    <div class="alert" style="background:#dcfce7;color:#14532d;border-radius:9px;padding:12px 16px;font-size:.85rem;margin-bottom:20px;border:1px solid #bbf7d0;">
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="admin@example.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="password">Mot de passe</label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link" style="font-size:.8rem;">
                    Mot de passe oublié ?
                </a>
                @endif
            </div>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="••••••••">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="d-flex align-items-center gap-2" style="cursor:pointer;font-size:.85rem;color:#4a6a4a;">
                <input type="checkbox" name="remember" id="remember_me"
                       style="width:16px;height:16px;accent-color:#16a34a;">
                Se souvenir de moi
            </label>
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
        </button>

        <div class="text-center mt-4" style="font-size:.78rem;color:#6b8c6b;">
            Accès réservé aux utilisateurs autorisés.<br>
            Contactez l'administrateur pour un compte.
        </div>
    </form>

</x-guest-layout>
