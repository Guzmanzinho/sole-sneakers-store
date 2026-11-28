<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Sapatilha;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totais' => [
                'Sapatilhas' => Sapatilha::count(),
                'Marcas' => Marca::count(),
                'Utilizadores' => User::count(),
                'Sem stock' => Sapatilha::where('stock', 0)->count(),
            ],
            'sapatilhas' => Sapatilha::with('marca')->latest()->latest('id')->take(5)->get(),
        ]);
    }
}
