<?php

namespace App\Http\Controllers;

use App\Models\Sapatilha;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoritoController extends Controller
{
    public function index(Request $pedido): View
    {
        return view('favoritos.index', [
            'sapatilhas' => $pedido->user()->favoritos()->with('marca')->orderByPivot('created_at', 'desc')->orderByDesc('sapatilhas.id')->paginate(12),
        ]);
    }

    public function store(Request $pedido, Sapatilha $sapatilha): RedirectResponse
    {
        try {
            $pedido->user()->favoritos()->syncWithoutDetaching([$sapatilha->id]);
        } catch (UniqueConstraintViolationException) {
            // Outra submissão do mesmo favorito pode chegar antes desta.
        }

        return back()->with('sucesso', 'Sapatilha guardada nos favoritos.');
    }

    public function destroy(Request $pedido, Sapatilha $sapatilha): RedirectResponse
    {
        $pedido->user()->favoritos()->detach($sapatilha->id);

        return back()->with('sucesso', 'Sapatilha removida dos favoritos.');
    }
}
