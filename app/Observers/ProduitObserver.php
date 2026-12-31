<?php

namespace App\Observers;

use App\Models\Produit;
use App\Models\HistoriqueActivite;

class ProduitObserver
{
    public function created(Produit $produit): void
    {
        HistoriqueActivite::enregistrer(
            'créé', 'Produit', $produit->id,
            "Produit « {$produit->designation} » ajouté ({$produit->code_produit})"
        );
    }

    public function updated(Produit $produit): void
    {
        HistoriqueActivite::enregistrer(
            'modifié', 'Produit', $produit->id,
            "Produit « {$produit->designation} » modifié"
        );
    }

    public function deleted(Produit $produit): void
    {
        HistoriqueActivite::enregistrer(
            'supprimé', 'Produit', $produit->id,
            "Produit {$produit->code_produit} supprimé"
        );
    }
}
