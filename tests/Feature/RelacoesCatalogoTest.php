<?php

namespace Tests\Feature;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelacoesCatalogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_marca_agrupa_apenas_as_suas_sapatilhas(): void
    {
        $marca = Marca::factory()->create();
        $sapatilha = Sapatilha::factory()->for($marca)->create();
        Sapatilha::factory()->create();

        $this->assertTrue($sapatilha->marca->is($marca));
        $this->assertSame([$sapatilha->id], $marca->sapatilhas->modelKeys());
    }

    public function test_a_base_de_dados_protege_uma_marca_com_sapatilhas(): void
    {
        $sapatilha = Sapatilha::factory()->create();

        $this->expectException(QueryException::class);
        $sapatilha->marca->delete();
    }
}
