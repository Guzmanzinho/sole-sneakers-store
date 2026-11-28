<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistoMarcaRequest;
use App\Models\Marca;
use App\Services\ImagensCatalogo;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(Request $pedido): View
    {
        $filtros = $pedido->validate(['q' => ['nullable', 'string', 'max:100']]);

        return view('admin.marcas.index', [
            'marcas' => Marca::withCount('sapatilhas')
                ->when(filled($filtros['q'] ?? null), fn ($query) => $query->whereLike('nome', '%'.$filtros['q'].'%'))
                ->orderBy('nome')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.marcas.formulario', ['marca' => new Marca]);
    }

    public function store(RegistoMarcaRequest $pedido, ImagensCatalogo $imagens): RedirectResponse
    {
        $marca = $this->guardar($pedido, $imagens, new Marca);

        return to_route('admin.marcas.show', $marca)->with('sucesso', 'Marca criada.');
    }

    public function show(Marca $marca): View
    {
        return view('admin.marcas.show', [
            'marca' => $marca->loadCount('sapatilhas'),
            'sapatilhas' => $marca->sapatilhas()->orderBy('nome')->paginate(12),
        ]);
    }

    public function edit(Marca $marca): View
    {
        return view('admin.marcas.formulario', compact('marca'));
    }

    public function update(RegistoMarcaRequest $pedido, Marca $marca, ImagensCatalogo $imagens): RedirectResponse
    {
        $this->guardar($pedido, $imagens, $marca);

        return to_route('admin.marcas.show', $marca)->with('sucesso', 'Marca atualizada.');
    }

    public function destroy(Marca $marca, ImagensCatalogo $imagens): RedirectResponse
    {
        if ($marca->sapatilhas()->doesntExist()) {
            try {
                $imagens->eliminar($marca);

                return to_route('admin.marcas.index')->with('sucesso', 'Marca eliminada.');
            } catch (QueryException $erro) {
                if ($marca->sapatilhas()->doesntExist()) {
                    throw $erro;
                }
            }
        }

        return to_route('admin.marcas.show', $marca)
            ->with('erro', 'Não é possível eliminar uma marca com sapatilhas associadas.');
    }

    private function guardar(RegistoMarcaRequest $pedido, ImagensCatalogo $imagens, Marca $marca): Marca
    {
        try {
            return $imagens->guardar($marca, $pedido->safe()->except('imagem'), $pedido->file('imagem'));
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nome' => 'Já existe uma marca com este nome ou endereço.']);
        }
    }
}
