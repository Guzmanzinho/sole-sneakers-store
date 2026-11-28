<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class ImagemCatalogoRequest extends FormRequest
{
    protected function regrasImagem(): array
    {
        return [
            $this->isMethod('post') ? 'required' : 'nullable',
            'bail', 'file', 'image', 'mimes:jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120',
            'dimensions:min_width=100,min_height=100,max_width=5000,max_height=5000',
        ];
    }

    public function messages(): array
    {
        return [
            'imagem.mimes' => 'Carregue uma imagem JPEG, PNG ou WebP.',
            'imagem.extensions' => 'A extensão da imagem deve ser JPG, JPEG, PNG ou WebP.',
            'imagem.max' => 'A imagem não pode exceder 5 MB.',
            'imagem.dimensions' => 'A imagem deve ter entre 100 e 5000 píxeis em cada dimensão.',
        ];
    }
}
