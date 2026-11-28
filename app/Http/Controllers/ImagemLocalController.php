<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImagemLocalController extends Controller
{
    public function __invoke(string $ficheiro): StreamedResponse
    {
        abort_unless(app()->environment('local', 'testing') && config('sole.imagem_driver') === 'local', 404);

        $disco = Storage::disk('public');
        $caminho = 'catalogo/'.$ficheiro;
        abort_unless($disco->exists($caminho), 404);

        return $disco->response($caminho, headers: ['Cache-Control' => 'public, max-age=86400']);
    }
}
