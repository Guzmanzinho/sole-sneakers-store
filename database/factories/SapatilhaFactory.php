<?php

namespace Database\Factories;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Sapatilha> */
class SapatilhaFactory extends Factory
{
    public function definition(): array
    {
        $nome = 'Sapatilha '.fake()->unique()->numerify('#######');

        return [
            'marca_id' => Marca::factory(),
            'nome' => $nome,
            'slug' => Str::slug($nome),
            'descricao' => 'Sapatilha de demonstração com uma sola flexível para uso diário.',
            'preco' => fake()->numberBetween(3500, 19900) / 100,
            'cor' => 'Branco',
            'genero' => 'unissexo',
            'categoria' => 'lifestyle',
            'stock' => 8,
            'imagem_url' => '/catalogo/01.webp',
        ];
    }
}
