<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can($this->isMethod('post') ? 'creer-produits' : 'modifier-produits');
    }

    public function rules(): array
    {
        return [
            'designation' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'prix_unitaire' => 'required|numeric|min:0|max:99999999',
            'unite' => 'nullable|string|max:50',
            'stock' => 'nullable|integer|min:0|max:1000000',
        ];
    }

    /**
     * Les colonnes unite et stock ne sont pas nullables : un champ vide prend la valeur par défaut.
     */
    public function donnees(): array
    {
        $donnees = $this->validated();
        $donnees['unite'] = ($donnees['unite'] ?? null) ?: 'pièce';
        $donnees['stock'] = $donnees['stock'] ?? 0;

        return $donnees;
    }
}
