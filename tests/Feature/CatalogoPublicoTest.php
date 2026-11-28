<?php

namespace Tests\Feature;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CatalogoPublicoTest extends TestCase
{
    use RefreshDatabase;

    public function test_as_paginas_publicas_apresentam_os_dados_do_catalogo(): void
    {
        $sapatilha = Sapatilha::factory()->create(['stock' => 0]);
        $marca = $sapatilha->marca;

        $this->get(route('inicio'))->assertOk()->assertSee('Mais do que');
        $this->get(route('sapatilhas.index'))->assertOk()->assertSee($sapatilha->nome);
        $this->get(route('sapatilhas.show', $sapatilha->slug))->assertOk()->assertSee('Esgotada');
        $this->get(route('marcas.index'))->assertOk()->assertSee($marca->nome);
        $this->get(route('marcas.show', $marca->slug))->assertOk()->assertSee($sapatilha->nome);
        $this->get(route('contactos'))->assertOk()->assertSee('Funchal, Madeira');
        $this->get(route('sapatilhas.show', 'inexistente'))->assertNotFound();
    }

    public function test_o_catalogo_pesquisa_filtra_e_ordena_no_servidor(): void
    {
        $marca = Marca::factory()->create();
        $escolhida = Sapatilha::factory()->for($marca)->create([
            'nome' => 'Rápida Atlântica', 'preco' => '39.95', 'stock' => 3, 'genero' => 'mulher', 'categoria' => 'running',
        ]);
        $cara = Sapatilha::factory()->for($marca)->create([
            'nome' => 'Rápida Noturna', 'preco' => '109.90', 'stock' => 7, 'genero' => 'mulher', 'categoria' => 'running',
        ]);
        Sapatilha::factory()->for($marca)->create(['nome' => 'Rápida Esgotada', 'stock' => 0]);
        Sapatilha::factory()->create(['nome' => 'Rápida Livre', 'genero' => 'mulher', 'categoria' => 'running']);

        $filtros = ['q' => 'Rápida', 'marca' => $marca->slug, 'genero' => 'mulher', 'categoria' => 'running', 'disponibilidade' => 'disponivel'];
        foreach (['preco-asc' => [$escolhida->id, $cara->id], 'preco-desc' => [$cara->id, $escolhida->id]] as $ordem => $ids) {
            $this->get(route('sapatilhas.index', $filtros + ['ordem' => $ordem]))
                ->assertOk()
                ->assertViewHas('sapatilhas', fn ($sapatilhas) => $sapatilhas->getCollection()->modelKeys() === $ids);
        }

        $this->get(route('sapatilhas.index', ['ordem' => 'stock']))->assertRedirect(route('sapatilhas.index'))->assertSessionHasErrors('ordem');
    }

    public function test_a_paginacao_conserva_a_pesquisa_e_a_ordem(): void
    {
        Sapatilha::factory()->count(14)->create(['cor' => 'Azul']);

        $this->get(route('sapatilhas.index', ['q' => 'Sapatilha', 'ordem' => 'preco-asc']))
            ->assertOk()
            ->assertViewHas('sapatilhas', fn ($paginador) => $paginador->total() === 14
                && $paginador->count() === 12 && str_contains($paginador->nextPageUrl(), 'q=Sapatilha')
                && str_contains($paginador->nextPageUrl(), 'ordem=preco-asc'));

        $this->get(route('sapatilhas.index', ['page' => 2]))
            ->assertViewHas('sapatilhas', fn ($paginador) => $paginador->count() === 2);
    }

    public function test_o_detalhe_da_marca_lista_as_suas_sapatilhas(): void
    {
        $sapatilha = Sapatilha::factory()->create();
        Sapatilha::factory()->create();

        $this->get(route('marcas.show', $sapatilha->marca->slug))->assertOk()
            ->assertViewHas('sapatilhas', fn ($sapatilhas) => $sapatilhas->getCollection()->modelKeys() === [$sapatilha->id]);
    }

    public function test_o_destaque_admite_zero_e_um_registo(): void
    {
        $this->get(route('inicio'))->assertOk()->assertDontSee('data-destaque', false);
        $sapatilha = Sapatilha::factory()->create();

        $this->get(route('inicio'))->assertOk()->assertSessionHas('destaque_sapatilha_id', $sapatilha->id);
        $this->get(route('inicio'))->assertOk()->assertSessionHas('destaque_sapatilha_id', $sapatilha->id);
    }

    public function test_o_destaque_roda_e_esta_presente_nas_cinco_paginas(): void
    {
        $a = Sapatilha::factory()->create();
        $b = Sapatilha::factory()->create();

        $paginas = [route('inicio'), route('sapatilhas.index'), route('sapatilhas.show', $a->slug), route('marcas.index'), route('marcas.show', $a->marca->slug)];
        $anterior = $a;
        foreach ($paginas as $pagina) {
            $esperada = $anterior->is($a) ? $b : $a;
            $this->withSession(['destaque_sapatilha_id' => $anterior->id])->get($pagina)
                ->assertOk()
                ->assertSee('data-destaque="'.$esperada->slug.'"', false)
                ->assertSessionHas('destaque_sapatilha_id', $esperada->id);
            $anterior = $esperada;
        }
    }

    public function test_o_contacto_valida_e_encaminha_uma_mensagem(): void
    {
        config(['sole.contacto_email' => 'destino@example.test', 'mail.default' => 'array']);
        Event::fake([MessageSending::class]);

        $this->from(route('contactos'))->post(route('contactos.enviar'), ['email' => 'inválido'])
            ->assertSessionHasErrors(['nome', 'email', 'mensagem']);

        $this->post(route('contactos.enviar'), [
            'nome' => 'Visitante', 'email' => 'visitante@example.test', 'mensagem' => 'Gostaria de saber mais sobre a coleção.',
        ])->assertRedirect(route('contactos'))->assertSessionHas('sucesso');

        Event::assertDispatched(MessageSending::class, fn ($evento) => $evento->message->getTo()[0]->getAddress() === 'destino@example.test');
    }
}
