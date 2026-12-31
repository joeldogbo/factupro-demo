<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFacture extends Model
{
    use HasFactory;

    protected $table = 'details_facture';

    protected $fillable = [
        'facture_id', 'produit_id', 'designation', 'quantite',
        'prix_unitaire', 'montant_ligne',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'montant_ligne' => 'decimal:2',
    ];

    /**
     * La facture parente.
     */
    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    /**
     * Le produit lié (optionnel).
     */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
