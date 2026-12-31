<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label class="form-label" for="name">Nom complet</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input id="name" type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name) }}" required autofocus>
        </div>
        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
        <label class="form-label" for="email">Adresse email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email) }}" required>
        </div>
        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn-green">
            <i class="bi bi-check2-circle"></i> Enregistrer
        </button>
        @if(session('status') === 'profile-updated')
            <span style="font-size:.82rem;color:var(--green-600);">
                <i class="bi bi-check-circle-fill me-1"></i>Enregistré.
            </span>
        @endif
    </div>
</form>
