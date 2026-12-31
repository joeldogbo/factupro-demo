<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreEntreprise extends Model
{
    use HasFactory;

    protected $table = 'parametres_entreprise';

    protected $fillable = [
        'nom_entreprise', 'slogan', 'adresse', 'ville', 'pays',
        'telephone', 'telephone2', 'email', 'site_web',
        'rccm', 'nif', 'logo_path',
        'tva_defaut', 'mentions_facture', 'conditions_paiement',
    ];

    protected $casts = [
        'tva_defaut' => 'decimal:2',
    ];

    public static function instance(): ?static
    {
        return static::first();
    }
}
