<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_client', 'nom', 'prenom', 'telephone', 'email', 'adresse', 'ville',
    ];

    /**
     * Les factures du client.
     */
    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    /**
     * Nom complet du client.
     */
    public function getNomCompletAttribute(): string
    {
        return trim($this->nom . ' ' . ($this->prenom ?? ''));
    }
}
