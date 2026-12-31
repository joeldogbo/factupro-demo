<x-guest-layout>
    <h2>Confirmer l'accès</h2>
    <p class="subtitle">Zone sécurisée. Veuillez confirmer votre mot de passe avant de continuer.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="Votre mot de passe">
            </div>
            @error('password')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-auth">
            <i class="bi bi-check-circle me-2"></i>Confirmer
        </button>
    </form>
</x-guest-layout>
