<?php

namespace App\Http\Controllers;

use App\Http\Requests\FactureRequest;
use App\Models\Client;
use App\Models\Facture;
use App\Models\ParametreEntreprise;
use App\Models\Produit;
use App\Services\CalculFacture;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $this->autoriser('voir-factures');
        $this->validerFiltres($request, [
            'type' => 'nullable|in:vente,proforma,bordereau',
            'statut' => 'nullable|in:brouillon,envoyée,payée,annulée',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $query = Facture::with('client');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('numero_facture', 'like', "%$s%")
                    ->orWhereHas('client', fn ($q2) => $q2->where('nom', 'like', "%$s%")->orWhere('prenom', 'like', "%$s%"));
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_facture', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_facture', '<=', $request->date_fin);
        }

        [$factures, $sort, $dir] = $this->trierEtPaginer(
            $query, $request,
            ['numero_facture', 'date_facture', 'date_echeance', 'montant_ttc', 'statut', 'type'],
            'date_facture', 'desc'
        );

        return view('factures.index', compact('factures', 'sort', 'dir'));
    }

    public function create()
    {
        $this->autoriser('creer-factures');
        $clients = Client::orderBy('nom')->get();
        $produits = Produit::orderBy('designation')->get();

        return view('factures.create', compact('clients', 'produits'));
    }

    public function store(FactureRequest $request)
    {
        $facture = DB::transaction(function () use ($request) {
            [$attributs, $lignes] = $this->preparer($request);

            $facture = Facture::create($attributs + [
                'numero_facture' => Facture::prochainNumero($request->type),
                'user_id' => $request->user()->id,
                'statut' => 'brouillon',
            ]);
            $facture->details()->createMany($lignes);

            return $facture;
        });

        return redirect()->route('factures.show', $facture)
            ->with('success', "Facture {$facture->numero_facture} créée avec succès.");
    }

    public function show(Facture $facture)
    {
        $this->autoriser('voir-factures');
        $facture->load('client', 'details.produit', 'user');
        $entreprise = ParametreEntreprise::instance();

        return view('factures.show', compact('facture', 'entreprise'));
    }

    public function edit(Facture $facture)
    {
        $this->autoriser('modifier-factures');
        $this->exigerBrouillon($facture, 'modifiées');
        $facture->load('details');
        $clients = Client::orderBy('nom')->get();
        $produits = Produit::orderBy('designation')->get();

        return view('factures.edit', compact('facture', 'clients', 'produits'));
    }

    public function update(FactureRequest $request, Facture $facture)
    {
        DB::transaction(function () use ($request, $facture) {
            $facture = Facture::lockForUpdate()->findOrFail($facture->id);
            $this->exigerBrouillon($facture, 'modifiées');

            [$attributs, $lignes] = $this->preparer($request);
            if ($request->type !== $facture->type) {
                $attributs['numero_facture'] = Facture::prochainNumero($request->type);
            }

            $facture->update($attributs);
            $facture->details()->delete();
            $facture->details()->createMany($lignes);
        });

        return redirect()->route('factures.show', $facture)
            ->with('success', 'Facture mise à jour avec succès.');
    }

    public function destroy(Facture $facture)
    {
        $this->autoriser('supprimer-factures');
        $this->exigerBrouillon($facture, 'supprimées');
        $facture->delete();

        return redirect()->route('factures.index')
            ->with('success', "Facture {$facture->numero_facture} supprimée.");
    }

    public function changerStatut(Request $request, Facture $facture)
    {
        $this->autoriser('modifier-factures');
        $request->validate(['statut' => 'required|in:brouillon,envoyée,payée,annulée']);

        $ancien = $facture->statut;
        $nouveau = $request->statut;

        DB::transaction(function () use ($facture, $nouveau, &$ancien) {
            $facture = Facture::lockForUpdate()->findOrFail($facture->id);
            $ancien = $facture->statut;

            if (! in_array($nouveau, $facture->statutsSuivants(), true)) {
                throw ValidationException::withMessages([
                    'statut' => "Passage de « {$ancien} » à « {$nouveau} » impossible.",
                ]);
            }

            $avant = in_array($ancien, ['envoyée', 'payée'], true);
            $apres = in_array($nouveau, ['envoyée', 'payée'], true);
            if ($facture->type !== 'proforma' && $avant !== $apres) {
                $this->mouvementStock($facture, $apres ? -1 : 1);
            }

            $facture->update(['statut' => $nouveau]);
        });

        return back()->with('success', "Statut changé : {$ancien} → {$nouveau}.");
    }

    public function dupliquer(Facture $facture)
    {
        $this->autoriser('creer-factures');

        $nouvelle = DB::transaction(function () use ($facture) {
            $nouvelle = $facture->replicate();
            $nouvelle->numero_facture = Facture::prochainNumero($facture->type);
            $nouvelle->statut = 'brouillon';
            $nouvelle->date_facture = today();
            // Le délai de paiement est conservé, compté à partir d'aujourd'hui.
            $nouvelle->date_echeance = $facture->date_echeance
                ? today()->addDays((int) $facture->date_facture->diffInDays($facture->date_echeance))
                : null;
            $nouvelle->user_id = auth()->id();
            $nouvelle->save();

            foreach ($facture->details as $detail) {
                $nouvelle->details()->save($detail->replicate());
            }

            return $nouvelle;
        });

        return redirect()->route('factures.show', $nouvelle)
            ->with('success', "Facture dupliquée : {$nouvelle->numero_facture}");
    }

    public function generatePdf(Facture $facture)
    {
        $this->autoriser('voir-factures');
        $this->autoriser('exporter-factures');
        $facture->load('client', 'details', 'user');
        $entreprise = ParametreEntreprise::instance();

        return Pdf::loadView('factures.pdf', compact('facture', 'entreprise'))
            ->setPaper('a4', 'portrait')
            ->download($facture->numero_facture.'.pdf');
    }

    /**
     * Attributs calculés de la facture et lignes à enregistrer.
     *
     * @return array{0: array<string, mixed>, 1: array<int, array<string, mixed>>}
     */
    private function preparer(FactureRequest $request): array
    {
        $calcul = CalculFacture::calculer($request->lignes(), $request->remise(), (float) $request->taux_tva);

        return [[
            'type' => $request->type,
            'client_id' => $request->client_id,
            'date_facture' => $request->date_facture,
            'date_echeance' => $request->date_echeance,
            'remise' => $request->remise(),
            'tva' => $request->taux_tva,
            'montant_ht' => $calcul['montant_ht'],
            'montant_tva' => $calcul['montant_tva'],
            'montant_ttc' => $calcul['montant_ttc'],
            'notes' => $request->notes,
            'conditions_paiement' => $request->conditions_paiement,
        ], $calcul['lignes']];
    }

    private function exigerBrouillon(Facture $facture, string $action): void
    {
        abort_if($facture->statut !== 'brouillon', 403, "Seules les factures en brouillon peuvent être {$action}.");
    }

    /**
     * Sort (-1) ou remet (+1) en stock les produits de la facture. À appeler dans une transaction.
     */
    private function mouvementStock(Facture $facture, int $sens): void
    {
        $quantites = $facture->details()->whereNotNull('produit_id')->get()
            ->groupBy('produit_id')->map->sum('quantite');

        $produits = Produit::whereIn('id', $quantites->keys())->orderBy('id')->lockForUpdate()->get();

        foreach ($produits->filter->gereStock() as $produit) {
            $quantite = $quantites[$produit->id];

            if ($sens < 0 && $produit->stock < $quantite) {
                throw ValidationException::withMessages([
                    'statut' => "Stock insuffisant pour « {$produit->designation} » : {$produit->stock} disponible(s), {$quantite} demandé(s).",
                ]);
            }

            Produit::whereKey($produit->id)->increment('stock', $sens * $quantite);
        }
    }
}
