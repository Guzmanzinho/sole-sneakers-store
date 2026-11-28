<?php

namespace App\Http\Requests;

use App\Models\Sapatilha;
use Illuminate\Validation\Rule;

class RegistoSapatilhaRequest extends ImagemCatalogoRequest
{
    protected function prepareForValidation(): void
    {
        $preco = $this->input('preco');
        if (is_string($preco) && preg_match('/^\d+,\d{1,2}$/D', $preco)) {
            $this->merge(['preco' => str_replace(',', '.', $preco)]);
        }
    }

    public function rules(): array
    {
        return [
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'descricao' => ['required', 'string', 'min:10', 'max:4000'],
            'preco' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'cor' => ['required', 'string', 'max:90'],
            'genero' => ['required', Rule::in(array_keys(Sapatilha::GENEROS))],
            'categoria' => ['required', Rule::in(array_keys(Sapatilha::CATEGORIAS))],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'imagem' => $this->regrasImagem(),
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'nome.min' => 'O nome da sapatilha deve ter pelo menos 3 caracteres.',
            'preco.gt' => 'O preço deve ser superior a zero.',
            'marca_id.exists' => 'A marca selecionada não existe.',
        ];
    }
}
