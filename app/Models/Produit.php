<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    /** Prestations : aucun stock à suivre. */
    public const UNITES_SANS_STOCK = ['forfait', 'heure', 'session'];

    protected $fillable = [
        'code_produit', 'categorie_id', 'designation', 'description', 'prix_unitaire', 'unite', 'stock',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function gereStock(): bool
    {
        return ! in_array($this->unite, self::UNITES_SANS_STOCK, true);
    }

    public function categorie()
    {
        return $this->belongsTo(CategorieProduit::class, 'categorie_id');
    }

    public function detailsFacture()
    {
        return $this->hasMany(DetailFacture::class);
    }
}
