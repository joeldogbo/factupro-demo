<x-guest-layout>
    <h2>Nouveau mot de passe</h2>
    <p class="subtitle">Choisissez un mot de passe sécurisé d'au moins 8 caractères.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $request->email) }}" required autofocus>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Nouveau mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="Minimum 8 caractères">
            </div>
            @error('password')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" required autocomplete="new-password" placeholder="Répéter le mot de passe">
            </div>
        </div>

        <button type="submit" class="btn-auth">
            <i class="bi bi-shield-check me-2"></i>Réinitialiser le mot de passe
        </button>
    </form>
</x-guest-layout>
