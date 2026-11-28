<?php

namespace Database\Factories;

use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Marca> */
class MarcaFactory extends Factory
{
    public function definition(): array
    {
        $nome = fake()->unique()->company();

        return [
            'nome' => $nome,
            'slug' => Str::slug($nome).'-'.Str::lower(Str::random(6)),
            'descricao' => 'Marca de demonstração dedicada a sapatilhas de uso diário.',
            'imagem_url' => '/catalogo/01.webp',
        ];
    }
}
