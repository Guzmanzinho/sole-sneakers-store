<?php

namespace App\Services;

use App\Models\Sapatilha;
use Illuminate\Contracts\Session\Session;

class DestaqueSapatilha
{
    public function escolher(Session $sessao): ?Sapatilha
    {
        $anterior = $sessao->get('destaque_sapatilha_id');
        $consulta = Sapatilha::with('marca');
        $destaque = (clone $consulta)->when($anterior, fn ($query) => $query->whereKeyNot($anterior))->inRandomOrder()->first()
            ?? $consulta->first();

        $sessao->put('destaque_sapatilha_id', $destaque?->id);

        return $destaque;
    }
}
