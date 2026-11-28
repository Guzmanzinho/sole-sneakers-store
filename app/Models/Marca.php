<?php

namespace App\Models;

use Database\Factories\MarcaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marca extends Model
{
    /** @use HasFactory<MarcaFactory> */
    use HasFactory;

    protected $table = 'marcas';

    protected $fillable = ['nome', 'slug', 'descricao', 'imagem_url', 'imagem_public_id'];

    public function sapatilhas(): HasMany
    {
        return $this->hasMany(Sapatilha::class);
    }
}
