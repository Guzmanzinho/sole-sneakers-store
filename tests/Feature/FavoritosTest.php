<?php

namespace Tests\Feature;

use App\Models\Sapatilha;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritosTest extends TestCase
{
    use RefreshDatabase;

    public function test_so_clientes_autenticados_podem_aceder_aos_favoritos(): void
    {
        $sapatilha = Sapatilha::factory()->create();

        $this->get(route('favoritos.index'))->assertRedirect(route('login'));
        $this->post(route('favoritos.store', $sapatilha->slug))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get(route('favoritos.index'))->assertForbidden();
    }

    public function test_o_cliente_pode_guardar_e_remover_uma_sapatilha_sem_duplicados(): void
    {
        $cliente = User::factory()->create();
        $sapatilha = Sapatilha::factory()->create();
        $url = route('favoritos.store', $sapatilha->slug);
        $this->actingAs($cliente)->from(route('favoritos.index'))->post($url)->assertRedirect(route('favoritos.index'));
        $this->post($url)->assertSessionHas('sucesso');
        $this->assertDatabaseCount('favoritos', 1);
        $this->get(route('favoritos.index'))->assertOk()->assertSee($sapatilha->nome)->assertSee('Remover dos favoritos');
        $this->delete(route('favoritos.destroy', $sapatilha->slug))->assertSessionHas('sucesso');
        $this->assertDatabaseCount('favoritos', 0);
        $this->get(route('favoritos.index'))->assertOk()->assertSee('Ainda não tem favoritos.');
    }

    public function test_uma_conta_so_pode_consultar_e_alterar_os_seus_favoritos(): void
    {
        $deOutraConta = Sapatilha::factory()->create();
        $outra = User::factory()->create();
        $outra->favoritos()->attach($deOutraConta);
        $cliente = User::factory()->create();

        $this->actingAs($cliente)->get(route('favoritos.index'))->assertOk()->assertDontSee($deOutraConta->nome);
        $this->delete(route('favoritos.destroy', $deOutraConta->slug), ['user_id' => $outra->id]);
        $this->assertDatabaseHas('favoritos', ['user_id' => $outra->id, 'sapatilha_id' => $deOutraConta->id]);
        $this->post(route('favoritos.store', $deOutraConta->slug), ['user_id' => $outra->id]);
        $this->assertDatabaseHas('favoritos', ['user_id' => $cliente->id, 'sapatilha_id' => $deOutraConta->id]);
    }
}
