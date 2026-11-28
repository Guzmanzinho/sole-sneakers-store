<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiltrosCatalogoRequest;
use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\View\View;

class SapatilhaController extends Controller
{
    public function index(FiltrosCatalogoRequest $pedido): View
    {
        $filtros = $pedido->validated();
        $consulta = Sapatilha::with('marca')
            ->when(filled($filtros['q'] ?? null), fn ($query) => $query->whereLike('nome', '%'.$filtros['q'].'%'))
            ->when($filtros['marca'] ?? null, fn ($query, $slug) => $query->whereHas('marca', fn ($marca) => $marca->where('slug', $slug)))
            ->when($filtros['genero'] ?? null, fn ($query, $valor) => $query->where('genero', $valor))
            ->when($filtros['categoria'] ?? null, fn ($query, $valor) => $query->where('categoria', $valor));

        match ($filtros['disponibilidade'] ?? null) {
            'disponivel' => $consulta->where('stock', '>', 0),
            'esgotada' => $consulta->where('stock', 0),
            default => null,
        };

        match ($filtros['ordem'] ?? 'recentes') {
            'preco-asc' => $consulta->orderBy('preco')->orderBy('id'),
            'preco-desc' => $consulta->orderByDesc('preco')->orderBy('id'),
            default => $consulta->latest()->latest('id'),
        };

        return view('sapatilhas.index', [
            'sapatilhas' => $consulta->paginate(12)->appends(collect($filtros)->except('page')->all()),
            'marcas' => Marca::orderBy('nome')->get(['nome', 'slug']),
            'filtros' => $filtros,
        ]);
    }

    public function show(Sapatilha $sapatilha): View
    {
        $relacionadas = Sapatilha::with('marca')->whereKeyNot($sapatilha->id)
            ->where(fn ($consulta) => $consulta->where('marca_id', $sapatilha->marca_id)->orWhere('categoria', $sapatilha->categoria))
            ->orderByRaw('CASE WHEN marca_id = ? THEN 0 ELSE 1 END', [$sapatilha->marca_id])
            ->latest()->latest('id')->take(4)->get();

        return view('sapatilhas.show', ['sapatilha' => $sapatilha->load('marca'), 'relacionadas' => $relacionadas]);
    }
}
