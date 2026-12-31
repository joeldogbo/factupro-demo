<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code_produit' => fake()->unique()->numerify('PRD-T####'),
            'designation' => 'Produit de test',
            'prix_unitaire' => 1000,
            'unite' => 'pièce',
            'stock' => 100,
        ];
    }
}
