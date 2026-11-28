<?php

namespace App\Services;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ImagensCatalogo
{
    public function __construct(private ArmazenamentoImagem $armazenamento) {}

    public function guardar(Marca|Sapatilha $modelo, array $dados, ?UploadedFile $imagem): Marca|Sapatilha
    {
        $nova = [];
        if ($imagem) {
            try {
                $nova = $this->armazenamento->guardar($imagem);
            } catch (Throwable $erro) {
                Log::warning('Não foi possível guardar a imagem do catálogo.', ['tipo_erro' => $erro::class]);
                throw ValidationException::withMessages(['imagem' => 'Não foi possível guardar a imagem. Tente novamente.']);
            }
        }

        try {
            [$registo, $anterior] = DB::transaction(function () use ($modelo, $dados, $nova): array {
                if ($modelo->exists) {
                    $registo = $modelo->newQuery()->lockForUpdate()->findOrFail($modelo->getKey());
                } else {
                    $registo = $modelo;
                    $base = Str::slug($dados['nome']) ?: $modelo->getTable();
                    $dados['slug'] = $modelo->newQuery()->where('slug', $base)->exists()
                        ? $base.'-'.Str::lower(Str::random(10))
                        : $base;
                }

                $anterior = $nova !== [] ? $registo->imagem_public_id : null;
                $registo->fill($dados + $nova)->save();

                return [$registo, $anterior];
            });
        } catch (Throwable $erro) {
            $this->armazenamento->limpar($nova['imagem_public_id'] ?? null);
            throw $erro;
        }

        $this->armazenamento->limpar($anterior);

        return $registo;
    }

    public function eliminar(Marca|Sapatilha $modelo): void
    {
        $publicId = DB::transaction(function () use ($modelo): ?string {
            $registo = $modelo->newQuery()->lockForUpdate()->findOrFail($modelo->getKey());
            $publicId = $registo->imagem_public_id;
            $registo->delete();

            return $publicId;
        });

        $this->armazenamento->limpar($publicId);
    }
}
