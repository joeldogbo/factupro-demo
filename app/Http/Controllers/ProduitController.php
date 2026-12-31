<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Afficher la liste des produits.
     */
    public function index(Request $request)
    {
        $this->autoriser('voir-produits');
        $this->validerFiltres($request, [
            'unite' => 'nullable|string|max:50',
            'stock_filter' => 'nullable|in:rupture,faible,ok',
        ]);
        $query = Produit::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('designation', 'like', "%{$s}%")
                  ->orWhere('code_produit', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }
        if ($request->filled('unite')) {
            $query->where('unite', $request->unite);
        }
        if ($request->filled('stock_filter')) {
            if ($request->stock_filter === 'rupture') {
                $query->where('stock', 0)->whereNotIn('unite', Produit::UNITES_SANS_STOCK);
            } elseif ($request->stock_filter === 'faible') {
                $query->whereBetween('stock', [1, 5]);
            } elseif ($request->stock_filter === 'ok') {
                $query->where('stock', '>', 5);
            }
        }

        $sortable = ['designation', 'code_produit', 'prix_unitaire', 'stock', 'created_at'];
        [$produits, $sort, $dir] = $this->trierEtPaginer($query, $request, $sortable, 'designation');
        $unites   = Produit::distinct()->orderBy('unite')->pluck('unite');

        return view('produits.index', compact('produits', 'unites', 'sort', 'dir'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->autoriser('creer-produits');
        return view('produits.create');
    }

    /**
     * Enregistrer un nouveau produit.
     */
    public function store(ProduitRequest $request)
    {
        $validated = $request->donnees();

        // Générer un code produit automatique
        $dernier = Produit::max('id') ?? 0;
        $validated['code_produit'] = 'PRD-' . str_pad($dernier + 1, 4, '0', STR_PAD_LEFT);

        Produit::create($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Afficher un produit.
     */
    public function show(Produit $produit)
    {
        $this->autoriser('voir-produits');
        $produit->load(['categorie', 'detailsFacture.facture.client']);
        return view('produits.show', compact('produit'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Produit $produit)
    {
        $this->autoriser('modifier-produits');
        return view('produits.edit', compact('produit'));
    }

    /**
     * Mettre à jour un produit.
     */
    public function update(ProduitRequest $request, Produit $produit)
    {
        $validated = $request->donnees();

        $produit->update($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit modifié avec succès.');
    }

    /**
     * Supprimer un produit.
     */
    public function destroy(Produit $produit)
    {
        $this->autoriser('supprimer-produits');
        $produit->delete();
        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé avec succès.');
    }
}
