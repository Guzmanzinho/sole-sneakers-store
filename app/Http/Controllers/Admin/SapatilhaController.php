<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistoSapatilhaRequest;
use App\Models\Marca;
use App\Models\Sapatilha;
use App\Services\ImagensCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SapatilhaController extends Controller
{
    public function index(Request $pedido): View
    {
        $filtros = $pedido->validate(['q' => ['nullable', 'string', 'max:100']]);

        return view('admin.sapatilhas.index', [
            'sapatilhas' => Sapatilha::with('marca')
                ->when(filled($filtros['q'] ?? null), fn ($query) => $query->whereLike('nome', '%'.$filtros['q'].'%'))
                ->latest()->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return $this->formulario(new Sapatilha);
    }

    public function store(RegistoSapatilhaRequest $pedido, ImagensCatalogo $imagens): RedirectResponse
    {
        $sapatilha = $imagens->guardar(new Sapatilha, $pedido->safe()->except('imagem'), $pedido->file('imagem'));

        return to_route('admin.sapatilhas.show', $sapatilha)->with('sucesso', 'Sapatilha criada.');
    }

    public function show(Sapatilha $sapatilha): View
    {
        return view('admin.sapatilhas.show', ['sapatilha' => $sapatilha->load('marca')]);
    }

    public function edit(Sapatilha $sapatilha): View
    {
        return $this->formulario($sapatilha);
    }

    public function update(RegistoSapatilhaRequest $pedido, Sapatilha $sapatilha, ImagensCatalogo $imagens): RedirectResponse
    {
        $imagens->guardar($sapatilha, $pedido->safe()->except('imagem'), $pedido->file('imagem'));

        return to_route('admin.sapatilhas.show', $sapatilha)->with('sucesso', 'Sapatilha atualizada.');
    }

    public function destroy(Sapatilha $sapatilha, ImagensCatalogo $imagens): RedirectResponse
    {
        $imagens->eliminar($sapatilha);

        return to_route('admin.sapatilhas.index')->with('sucesso', 'Sapatilha eliminada.');
    }

    private function formulario(Sapatilha $sapatilha): View
    {
        return view('admin.sapatilhas.formulario', [
            'sapatilha' => $sapatilha,
            'marcas' => Marca::orderBy('nome')->get(['id', 'nome']),
        ]);
    }
}
