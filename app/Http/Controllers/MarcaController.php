<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(): View
    {
        return view('marcas.index', ['marcas' => Marca::withCount('sapatilhas')->orderBy('nome')->paginate(12)]);
    }

    public function show(Marca $marca): View
    {
        return view('marcas.show', [
            'marca' => $marca->loadCount('sapatilhas'),
            'sapatilhas' => $marca->sapatilhas()->with('marca')->latest()->latest('id')->paginate(12),
        ]);
    }
}
