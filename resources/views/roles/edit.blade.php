@extends('layouts.app')
@section('title', 'Modifier rôle')
@section('breadcrumb', 'Administration / Rôles / Modifier')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-shield-lock"></i></span>
        Modifier : {{ $role->name }}
    </h1>
    <a href="{{ route('roles.index') }}" class="btn-ghost"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">
<form method="POST" action="{{ route('roles.update', $role) }}">
@csrf @method('PUT')
<div class="card mb-4">
    <div class="card-header card-header-green">
        <i class="bi bi-shield me-2" style="color:var(--green-600);"></i>Informations du rôle
    </div>
    <div class="card-body p-4">
        <div class="mb-0">
            <label class="form-label">Nom du rôle <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $role->name) }}" required
                   {{ in_array($role->name, ['admin','gestionnaire','lecteur']) ? 'readonly style=background:#f4f7f4;color:#6b8c6b;' : '' }}>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header card-header-green d-flex align-items-center justify-content-between">
        <span><i class="bi bi-key me-2" style="color:var(--green-600);"></i>Permissions</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn-green" style="font-size:.75rem;padding:4px 10px;" onclick="toggleAll(true)">
                <i class="bi bi-check-all"></i> Tout cocher
            </button>
            <button type="button" class="btn-ghost" style="font-size:.75rem;padding:4px 10px;" onclick="toggleAll(false)">
                <i class="bi bi-x"></i> Tout décocher
            </button>
        </div>
    </div>
    <div class="card-body p-4">
        @foreach($permissions as $group => $perms)
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--green-700);">{{ $group }}</span>
                <button type="button" class="btn btn-sm" onclick="toggleGroup('{{ Str::slug($group) }}')"
                        style="font-size:.65rem;padding:2px 8px;background:var(--green-50);color:var(--green-700);border:1px solid var(--green-200);border-radius:99px;">
                    Tout
                </button>
            </div>
            <div class="row g-2" id="group-{{ Str::slug($group) }}">
                @foreach($perms as $perm)
                <div class="col-md-6">
                    <label class="d-flex align-items-center gap-2 p-2 rounded-2"
                           style="cursor:pointer;border:1px solid {{ in_array($perm->name, $rolePermissions) ? 'var(--green-300,#86efac)' : '#e4ede4' }};
                                  background:{{ in_array($perm->name, $rolePermissions) ? 'var(--green-50)' : '#fafdf8' }};transition:all .15s;"
                           onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background=''">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="perm-cb"
                               style="width:16px;height:16px;accent-color:#16a34a;"
                               {{ in_array($perm->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                        <span style="font-size:.8rem;font-family:monospace;color:#2d4a2d;">{{ $perm->name }}</span>
                    </label>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('roles.index') }}" class="btn-ghost">Annuler</a>
    <button type="submit" class="btn-green"><i class="bi bi-check2-circle"></i> Enregistrer</button>
</div>
</form>
</div>
</div>
@endsection

@push('scripts')
<script>
function toggleAll(checked) {
    document.querySelectorAll('.perm-cb').forEach(cb => cb.checked = checked);
}
function toggleGroup(groupSlug) {
    const cbs = document.querySelectorAll(`#group-${groupSlug} .perm-cb`);
    const allChecked = [...cbs].every(cb => cb.checked);
    cbs.forEach(cb => cb.checked = !allChecked);
}
</script>
@endpush
