<?php

namespace App\Notifications;

use App\Models\Facture;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FactureStatutChange extends Notification
{
    use Queueable;

    public function __construct(
        public Facture $facture,
        public string $evenement
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $messages = [
            'créée' => "Nouvelle facture {$this->facture->numero_facture} créée — " . number_format($this->facture->montant_ttc, 0, ',', ' ') . ' FCFA',
            'payée' => "✓ Facture {$this->facture->numero_facture} marquée PAYÉE — " . number_format($this->facture->montant_ttc, 0, ',', ' ') . ' FCFA',
        ];

        return [
            'titre'       => $messages[$this->evenement] ?? "Facture {$this->facture->numero_facture} mise à jour",
            'facture_id'  => $this->facture->id,
            'numero'      => $this->facture->numero_facture,
            'evenement'   => $this->evenement,
            'montant_ttc' => $this->facture->montant_ttc,
            'client_nom'  => $this->facture->client?->nom,
            'icone'       => $this->evenement === 'payée' ? 'bi-check2-circle' : 'bi-receipt',
            'couleur'     => $this->evenement === 'payée' ? '#16a34a' : '#0891b2',
        ];
    }
}
