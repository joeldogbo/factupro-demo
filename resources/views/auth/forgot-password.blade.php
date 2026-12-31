<x-guest-layout>
    <h2>Mot de passe oublié</h2>
    <p class="subtitle">Saisissez votre email et nous vous enverrons un lien de réinitialisation.</p>

    @if(session('status'))
        <div class="alert mb-3" style="background:#dcfce7;color:#14532d;border-radius:8px;padding:12px 16px;font-size:.85rem;border:none;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus placeholder="votre@example.com">
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-auth">
            <i class="bi bi-send me-2"></i>Envoyer le lien
        </button>
        <div class="text-center mt-4" style="font-size:.83rem;color:#6b8c6b;">
            <a href="{{ route('login') }}" class="auth-link"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a>
        </div>
    </form>
</x-guest-layout>
