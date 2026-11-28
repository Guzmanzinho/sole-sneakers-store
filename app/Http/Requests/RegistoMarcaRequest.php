<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class RegistoMarcaRequest extends ImagemCatalogoRequest
{
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:2', 'max:120', Rule::unique('marcas', 'nome')->ignore($this->route('marca'))],
            'descricao' => ['required', 'string', 'min:10', 'max:4000'],
            'imagem' => $this->regrasImagem(),
        ];
    }
}
