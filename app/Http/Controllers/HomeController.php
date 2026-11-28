<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('loja.inicio', [
            'novidades' => Sapatilha::with('marca')->latest()->latest('id')->take(4)->get(),
            'marcas' => Marca::withCount('sapatilhas')->orderBy('nome')->get(),
            'categorias' => Sapatilha::query()->select('categoria')->distinct()->pluck('categoria'),
        ]);
    }
}
