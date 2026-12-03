<?php

use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sole:inicializar-chave', function (): int {
    $chave = config('app.key');

    if ($chave === null || $chave === '') {
        return $this->call('key:generate');
    }

    $material = is_string($chave) && str_starts_with($chave, 'base64:')
        ? base64_decode(substr($chave, 7), strict: true)
        : $chave;

    if (! is_string($material) || ! Encrypter::supported($material, config('app.cipher'))) {
        $this->error('APP_KEY já existe, mas é inválida para o algoritmo configurado.');

        return 1;
    }

    $this->info('APP_KEY existente preservada.');

    return 0;
})->purpose('Gerar a chave de aplicação apenas quando estiver em falta');
