<?php

namespace App\Observers;

use App\Models\Facture;
use App\Models\HistoriqueActivite;
use App\Notifications\FactureStatutChange;
use App\Models\User;

class FactureObserver
{
    public function created(Facture $facture): void
    {
        HistoriqueActivite::enregistrer(
            'créé',
            'Facture',
            $facture->id,
            "Facture {$facture->numero_facture} créée pour {$facture->client?->nom}",
            ['numero' => $facture->numero_facture, 'type' => $facture->type, 'montant_ttc' => $facture->montant_ttc]
        );

        // Notifier les admins
        User::where('role', 'admin')->each(function ($admin) use ($facture) {
            $admin->notify(new FactureStatutChange($facture, 'créée'));
        });
    }

    public function updated(Facture $facture): void
    {
        if ($facture->wasChanged('statut')) {
            $ancien = $facture->getOriginal('statut');
            $nouveau = $facture->statut;

            HistoriqueActivite::enregistrer(
                'statut',
                'Facture',
                $facture->id,
                "Facture {$facture->numero_facture} : statut changé de « {$ancien} » → « {$nouveau} »",
                ['ancien_statut' => $ancien, 'nouveau_statut' => $nouveau]
            );

            if ($nouveau === 'payée') {
                User::where('role', 'admin')->each(function ($admin) use ($facture) {
                    $admin->notify(new FactureStatutChange($facture, 'payée'));
                });
            }
        } elseif ($facture->wasChanged()) {
            HistoriqueActivite::enregistrer(
                'modifié',
                'Facture',
                $facture->id,
                "Facture {$facture->numero_facture} modifiée",
                ['champs' => array_keys($facture->getChanges())]
            );
        }
    }

    public function deleted(Facture $facture): void
    {
        HistoriqueActivite::enregistrer(
            'supprimé',
            'Facture',
            $facture->id,
            "Facture {$facture->numero_facture} supprimée",
            ['numero' => $facture->numero_facture]
        );
    }
}
