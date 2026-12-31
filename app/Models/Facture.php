<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    private const PREFIXES = ['vente' => 'FAC', 'proforma' => 'PRO', 'bordereau' => 'BL'];

    /** Changements de statut autorisés. Payée et annulée sont définitifs. */
    private const TRANSITIONS = [
        'brouillon' => ['envoyée', 'payée', 'annulée'],
        'envoyée' => ['payée', 'annulée'],
    ];

    protected $fillable = [
        'numero_facture', 'type', 'client_id', 'user_id',
        'date_facture', 'date_echeance', 'statut',
        'remise', 'tva', 'montant_ht', 'montant_tva', 'montant_ttc', 'notes', 'conditions_paiement',
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'remise' => 'decimal:2',
        'tva' => 'decimal:2',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
    ];

    /**
     * @return array<int, string>
     */
    public function statutsSuivants(): array
    {
        return self::TRANSITIONS[$this->statut] ?? [];
    }

    /**
     * Numéro qui suit le plus grand déjà utilisé pour ce type et cette année.
     * À appeler dans une transaction ; l'index unique reste la garantie finale.
     */
    public static function prochainNumero(string $type): string
    {
        $prefixe = self::PREFIXES[$type].'-'.date('Y').'-';
        $dernier = static::where('numero_facture', 'like', $prefixe.'%')
            ->orderByRaw('LENGTH(numero_facture) DESC')
            ->orderByDesc('numero_facture')
            ->lockForUpdate()
            ->value('numero_facture');

        return $prefixe.str_pad((int) substr((string) $dernier, strlen($prefixe)) + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Le client de la facture.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * L'utilisateur qui a créé la facture.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function getMontantPayeAttribute(): float
    {
        return (float) $this->paiements()->sum('montant');
    }

    public function getMontantResteAttribute(): float
    {
        return (float) $this->montant_ttc - $this->montant_paye;
    }

    /**
     * Les lignes/détails de la facture.
     */
    public function details()
    {
        return $this->hasMany(DetailFacture::class);
    }

    /**
     * Couleur du badge selon le statut.
     */
    public function getCouleurStatutAttribute(): string
    {
        return match($this->statut) {
            'payée' => 'success',
            'envoyée' => 'primary',
            'annulée' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Label du type de facture.
     */
    public function getLabelTypeAttribute(): string
    {
        return match($this->type) {
            'vente' => 'Facture de vente',
            'proforma' => 'Facture proforma',
            'bordereau' => 'Bordereau de livraison',
            default => ucfirst($this->type),
        };
    }
}
