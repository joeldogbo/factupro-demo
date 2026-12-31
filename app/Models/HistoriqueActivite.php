<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class HistoriqueActivite extends Model
{
    protected $table = 'historique_activites';

    protected $fillable = [
        'user_id', 'action', 'modele', 'modele_id', 'description', 'ip_address', 'donnees',
    ];

    protected $casts = [
        'donnees' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function enregistrer(
        string $action,
        string $modele,
        ?int $modeleId,
        string $description,
        array $donnees = []
    ): void {
        static::create([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'modele'     => $modele,
            'modele_id'  => $modeleId,
            'description'=> $description,
            'ip_address' => Request::ip(),
            'donnees'    => $donnees ?: null,
        ]);
    }

    public function getIconeActionAttribute(): string
    {
        return match($this->action) {
            'créé'     => 'bi-plus-circle-fill',
            'modifié'  => 'bi-pencil-fill',
            'supprimé' => 'bi-trash-fill',
            'statut'   => 'bi-arrow-repeat',
            default    => 'bi-activity',
        };
    }

    public function getCouleurActionAttribute(): string
    {
        return match($this->action) {
            'créé'     => '#16a34a',
            'modifié'  => '#d97706',
            'supprimé' => '#dc2626',
            'statut'   => '#0891b2',
            default    => '#6b7280',
        };
    }
}
