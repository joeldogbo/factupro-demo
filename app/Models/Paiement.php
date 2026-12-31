<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'facture_id', 'montant', 'mode_paiement', 'date_paiement', 'reference', 'notes',
    ];

    protected $casts = [
        'montant'        => 'decimal:2',
        'date_paiement'  => 'date',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function getLabelModeAttribute(): string
    {
        return match($this->mode_paiement) {
            'espèces'      => 'Espèces',
            'chèque'       => 'Chèque',
            'virement'     => 'Virement bancaire',
            'orange_money' => 'Orange Money',
            'mtn_money'    => 'MTN Money',
            'wave'         => 'Wave',
            default        => 'Autre',
        };
    }
}
