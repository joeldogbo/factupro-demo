<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;

class DashboardController extends Controller
{
    public function index()
    {
        $this->autoriser('voir-dashboard');

        // Une seule requête pour tous les compteurs de factures.
        $parStatut = Facture::selectRaw('statut, COUNT(*) as nombre, SUM(montant_ttc) as total')
            ->groupBy('statut')->toBase()->get()->keyBy('statut');
        $nombre = fn (string $statut) => (int) ($parStatut[$statut]->nombre ?? 0);

        return view('dashboard', [
            'total_factures' => (int) $parStatut->sum('nombre'),
            'factures_payees' => $nombre('payée'),
            'factures_en_cours' => $nombre('envoyée'),
            'factures_brouillon' => $nombre('brouillon'),
            'factures_annulees' => $nombre('annulée'),
            'chiffre_affaires' => (float) ($parStatut['payée']->total ?? 0),
            'total_clients' => Client::count(),
            'total_produits' => Produit::count(),
            'factures_recentes' => Facture::with('client')->latest()->latest('id')->take(5)->get(),
        ]);
    }
}
