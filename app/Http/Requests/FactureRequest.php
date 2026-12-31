<?php

namespace App\Http\Requests;

use App\Models\Produit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class FactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can($this->isMethod('post') ? 'creer-factures' : 'modifier-factures');
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|integer|exists:clients,id',
            'type' => 'required|in:vente,proforma,bordereau',
            'date_facture' => 'required|date',
            'date_echeance' => 'nullable|date|after_or_equal:date_facture',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'remise' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'conditions_paiement' => 'nullable|string|max:2000',
            'produit_id' => 'required|array|list|min:1|max:100',
            'produit_id.*' => 'nullable|integer|exists:produits,id',
            'quantite' => 'required|array|list',
            'quantite.*' => 'required|integer|min:1|max:9999',
            'prix_unitaire' => 'required|array|list',
            'prix_unitaire.*' => 'required|numeric|min:0|max:99999999',
            'description' => 'nullable|array|list',
            'description.*' => 'nullable|string|max:255',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $nombre = count($this->input('produit_id'));
            if (count($this->input('quantite')) !== $nombre || count($this->input('prix_unitaire')) !== $nombre) {
                $validator->errors()->add('produit_id', 'Chaque ligne doit avoir un produit, une quantité et un prix.');

                return;
            }

            $totalHt = 0;
            foreach ($this->input('quantite') as $i => $quantite) {
                $totalHt += round($quantite * $this->input("prix_unitaire.$i"), 2);
            }
            if ($this->remise() > round($totalHt, 2)) {
                $validator->errors()->add('remise', 'La remise ne peut pas dépasser le total HT.');
            }
        }];
    }

    public function remise(): float
    {
        return (float) $this->input('remise', 0);
    }

    /**
     * Lignes prêtes à être calculées. Les produits sont chargés en une seule requête.
     */
    public function lignes(): array
    {
        $designations = Produit::whereIn('id', array_filter($this->input('produit_id')))->pluck('designation', 'id');

        return collect($this->input('produit_id'))->map(fn ($produitId, $i) => [
            'produit_id' => $produitId,
            'designation' => $this->input("description.$i") ?? $designations[$produitId] ?? 'Article',
            'quantite' => (int) $this->input("quantite.$i"),
            'prix_unitaire' => (float) $this->input("prix_unitaire.$i"),
        ])->all();
    }
}
