<p style="font-size:.875rem;color:#6b7280;margin-bottom:20px;">
    La suppression est définitive. Elle est refusée si vous avez créé des factures.
</p>

<button type="button" class="btn" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;border-radius:8px;padding:8px 18px;font-weight:500;font-size:.875rem;"
        data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
    <i class="bi bi-trash3 me-2"></i>Supprimer mon compte
</button>

{{-- Modal confirmation --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #fee2e2;background:#fff5f5;">
                <h5 class="modal-title" style="color:#7f1d1d;font-size:1rem;">
                    <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-body p-4">
                    <p style="font-size:.875rem;color:#4b5563;margin-bottom:16px;">
                        Êtes-vous sûr de vouloir supprimer votre compte ?
                        Cette action est <strong>irréversible</strong>.
                    </p>
                    <div>
                        <label class="form-label">Confirmez avec votre mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password"
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                   placeholder="Votre mot de passe actuel">
                        </div>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #fee2e2;">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn" style="background:#dc2626;color:#fff;border:none;border-radius:8px;padding:8px 18px;font-weight:500;">
                        <i class="bi bi-trash3 me-1"></i>Oui, supprimer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
