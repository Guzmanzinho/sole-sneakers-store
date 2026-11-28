<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ArmazenamentoImagem
{
    /** @return array{imagem_url: string, imagem_public_id: string} */
    public function guardar(UploadedFile $ficheiro): array
    {
        if (config('sole.imagem_driver') === 'local' && app()->environment('local', 'testing')) {
            $caminho = $ficheiro->store('catalogo', 'public');

            if ($caminho === false) {
                throw new RuntimeException('Falha ao guardar imagem local.');
            }

            return ['imagem_url' => '/storage/'.$caminho, 'imagem_public_id' => 'local:'.$caminho];
        }

        $id = 'sole/catalogo/'.Str::uuid();
        $resultado = $this->cloudinary()->uploadApi()->upload($ficheiro->getRealPath(), [
            'public_id' => $id,
            'resource_type' => 'image',
            'overwrite' => false,
        ]);

        $url = (string) ($resultado['secure_url'] ?? '');
        $publicId = (string) ($resultado['public_id'] ?? '');

        if (parse_url($url, PHP_URL_SCHEME) !== 'https' || $publicId !== $id) {
            $this->limpar($id);
            throw new RuntimeException('Resposta de imagem inválida.');
        }

        return ['imagem_url' => $url, 'imagem_public_id' => $publicId];
    }

    public function limpar(?string $publicId): void
    {
        if (! $publicId) {
            return;
        }

        try {
            if (str_starts_with($publicId, 'local:catalogo/') && app()->environment('local', 'testing')) {
                if (! Storage::disk('public')->delete(Str::after($publicId, 'local:'))) {
                    throw new RuntimeException('Falha ao remover o ficheiro local.');
                }
            } elseif (str_starts_with($publicId, 'sole/catalogo/')) {
                $resposta = $this->cloudinary()->uploadApi()->destroy($publicId, [
                    'resource_type' => 'image',
                    'invalidate' => true,
                ]);
                if (! in_array($resposta['result'] ?? null, ['ok', 'not found'], true)) {
                    throw new RuntimeException('O servidor de imagens recusou a eliminação.');
                }
            }
        } catch (Throwable $erro) {
            Log::warning('Não foi possível limpar uma imagem do catálogo.', [
                'public_id' => $publicId, 'tipo_erro' => $erro::class,
            ]);
        }
    }

    private function cloudinary(): Cloudinary
    {
        $url = config('sole.cloudinary_url');
        if (config('sole.imagem_driver') !== 'cloudinary' || ! is_string($url) || $url === '') {
            throw new RuntimeException('Armazenamento de imagens indisponível.');
        }

        return new Cloudinary($url);
    }
}
