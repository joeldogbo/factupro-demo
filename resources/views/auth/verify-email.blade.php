<x-guest-layout>
    <h2>Vérification de l'email</h2>
    <p class="subtitle">
        Merci pour votre inscription ! Avant de commencer, vérifiez votre adresse email en cliquant sur le lien envoyé.
    </p>

    @if(session('status') == 'verification-link-sent')
        <div class="mb-4" style="background:#dcfce7;color:#14532d;border-radius:8px;padding:12px 16px;font-size:.85rem;">
            <i class="bi bi-check-circle-fill me-2"></i>
            Un nouveau lien de vérification a été envoyé à votre adresse email.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn-auth">
            <i class="bi bi-envelope-check me-2"></i>Renvoyer l'email de vérification
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-100" style="background:transparent;border:1px solid #d4e8d4;border-radius:9px;padding:10px;font-size:.875rem;color:#6b8c6b;cursor:pointer;transition:all .2s;"
                onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='transparent'">
            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
        </button>
    </form>
</x-guest-layout>
