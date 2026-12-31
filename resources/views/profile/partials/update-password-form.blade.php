<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label class="form-label" for="current_password">Mot de passe actuel</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input id="current_password" type="password" name="current_password"
                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                   autocomplete="current-password">
            <button type="button" class="btn btn-ghost" onclick="togglePwd('current_password','eye0')">
                <i id="eye0" class="bi bi-eye"></i>
            </button>
        </div>
        @error('current_password', 'updatePassword')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label" for="new_password">Nouveau mot de passe</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input id="new_password" type="password" name="password"
                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                   autocomplete="new-password">
            <button type="button" class="btn btn-ghost" onclick="togglePwd('new_password','eye1')">
                <i id="eye1" class="bi bi-eye"></i>
            </button>
        </div>
        @error('password', 'updatePassword')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" autocomplete="new-password">
            <button type="button" class="btn btn-ghost" onclick="togglePwd('password_confirmation','eye2')">
                <i id="eye2" class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn-green">
            <i class="bi bi-shield-check"></i> Mettre à jour
        </button>
        @if(session('status') === 'password-updated')
            <span style="font-size:.82rem;color:var(--green-600);">
                <i class="bi bi-check-circle-fill me-1"></i>Mot de passe mis à jour.
            </span>
        @endif
    </div>
</form>

<script>
function togglePwd(fieldId, eyeId) {
    const f = document.getElementById(fieldId);
    const e = document.getElementById(eyeId);
    if (f.type === 'password') { f.type = 'text'; e.className = 'bi bi-eye-slash'; }
    else { f.type = 'password'; e.className = 'bi bi-eye'; }
}
</script>
