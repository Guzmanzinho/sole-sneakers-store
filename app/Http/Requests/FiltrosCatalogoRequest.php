<?php

namespace App\Http\Requests;

use App\Models\Sapatilha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FiltrosCatalogoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'marca' => ['nullable', 'string', 'max:180', 'exists:marcas,slug'],
            'genero' => ['nullable', Rule::in(array_keys(Sapatilha::GENEROS))],
            'categoria' => ['nullable', Rule::in(array_keys(Sapatilha::CATEGORIAS))],
            'disponibilidade' => ['nullable', Rule::in(['disponivel', 'esgotada'])],
            'ordem' => ['nullable', Rule::in(['recentes', 'preco-asc', 'preco-desc'])],
            'page' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('sapatilhas.index');
    }
}
