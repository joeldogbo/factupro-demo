<?php

namespace App\Observers;

use App\Models\Client;
use App\Models\HistoriqueActivite;

class ClientObserver
{
    public function created(Client $client): void
    {
        HistoriqueActivite::enregistrer(
            'créé', 'Client', $client->id,
            "Client {$client->nom} {$client->prenom} ajouté ({$client->code_client})"
        );
    }

    public function updated(Client $client): void
    {
        HistoriqueActivite::enregistrer(
            'modifié', 'Client', $client->id,
            "Client {$client->nom} {$client->prenom} modifié"
        );
    }

    public function deleted(Client $client): void
    {
        HistoriqueActivite::enregistrer(
            'supprimé', 'Client', $client->id,
            "Client {$client->code_client} — {$client->nom} supprimé"
        );
    }
}
