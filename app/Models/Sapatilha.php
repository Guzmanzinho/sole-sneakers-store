<?php

namespace App\Models;

use Database\Factories\SapatilhaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sapatilha extends Model
{
    /** @use HasFactory<SapatilhaFactory> */
    use HasFactory;

    public const GENEROS = ['homem' => 'Homem', 'mulher' => 'Mulher', 'unissexo' => 'Unissexo'];

    public const CATEGORIAS = [
        'lifestyle' => 'Lifestyle',
        'running' => 'Running',
        'basketball' => 'Basquetebol',
        'skate' => 'Skate',
        'training' => 'Treino',
    ];

    protected $table = 'sapatilhas';

    protected $fillable = [
        'marca_id', 'nome', 'slug', 'descricao', 'preco', 'cor', 'genero', 'categoria',
        'stock', 'imagem_url', 'imagem_public_id',
    ];

    protected function casts(): array
    {
        return ['preco' => 'decimal:2', 'stock' => 'integer'];
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    public function precoFormatado(): string
    {
        return number_format((float) $this->preco, 2, ',', "\u{00A0}")."\u{00A0}€";
    }

    public function disponivel(): bool
    {
        return $this->stock > 0;
    }

    public function temImagemIlustrativa(): bool
    {
        return str_starts_with($this->imagem_url, '/catalogo/');
    }
}
