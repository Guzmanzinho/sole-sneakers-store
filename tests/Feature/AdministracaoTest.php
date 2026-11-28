<?php

namespace Tests\Feature;

use App\Models\Marca;
use App\Models\Sapatilha;
use App\Models\User;
use App\Services\ArmazenamentoImagem;
use App\Services\ImagensCatalogo;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class AdministracaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['sole.imagem_driver' => 'local']);
        Storage::fake('public');
    }

    public function test_o_painel_e_o_crud_exigem_autenticacao_e_permissoes(): void
    {
        $sapatilha = Sapatilha::factory()->create();
        $marca = $sapatilha->marca;

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
        foreach (['marcas' => $marca, 'sapatilhas' => $sapatilha] as $recurso => $registo) {
            $this->get(route("admin.$recurso.create"))->assertForbidden();
            $this->post(route("admin.$recurso.store"))->assertForbidden();
            $this->get(route("admin.$recurso.edit", $registo))->assertForbidden();
            $this->put(route("admin.$recurso.update", $registo))->assertForbidden();
            $this->delete(route("admin.$recurso.destroy", $registo))->assertForbidden();
        }

        $this->comoAdmin();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Visão geral');
    }

    public function test_o_registo_publico_ignora_o_campo_de_administrador(): void
    {
        $this->post(route('register'), [
            'name' => 'Cliente',
            'email' => 'cliente@example.test',
            'password' => 'ExemploSeguro123',
            'password_confirmation' => 'ExemploSeguro123',
            'is_admin' => true,
        ])->assertRedirect();

        $this->assertFalse(User::where('email', 'cliente@example.test')->firstOrFail()->is_admin);
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_o_administrador_gerencia_marcas(): void
    {
        $this->comoAdmin();
        $dados = [
            'nome' => 'Marca Experimental',
            'descricao' => 'Descrição com os materiais e a origem da marca.',
            'imagem' => $this->imagem(),
        ];
        $this->post(route('admin.marcas.store'), $dados)->assertSessionHasNoErrors();
        $marca = Marca::where('nome', $dados['nome'])->firstOrFail();

        $this->get(route('admin.marcas.index'))->assertOk()->assertSee($marca->nome);
        $this->get(route('admin.marcas.show', $marca))->assertOk()->assertSee($marca->nome);
        $this->get(route('admin.marcas.edit', $marca))->assertOk();
        $this->put(route('admin.marcas.update', $marca), [
            'nome' => 'Marca Editada', 'descricao' => $dados['descricao'],
        ])->assertRedirect(route('admin.marcas.show', $marca));

        $this->assertSame($marca->imagem_public_id, $marca->fresh()->imagem_public_id);
        $this->delete(route('admin.marcas.destroy', $marca))->assertRedirect(route('admin.marcas.index'));
        $this->assertModelMissing($marca);
    }

    public function test_a_marca_valida_o_formulario_e_protege_a_relacao(): void
    {
        $this->comoAdmin();
        $this->post(route('admin.marcas.store'), ['nome' => 'A'])
            ->assertSessionHasErrors(['nome', 'descricao', 'imagem']);

        $sapatilha = Sapatilha::factory()->create();
        $this->delete(route('admin.marcas.destroy', $sapatilha->marca))->assertSessionHas('erro');
        $this->assertModelExists($sapatilha->marca);
    }

    public function test_o_administrador_gerencia_sapatilhas_e_substitui_a_imagem(): void
    {
        $this->comoAdmin();
        $marca = Marca::factory()->create();
        $dados = $this->dadosSapatilha($marca);
        $this->post(route('admin.sapatilhas.store'), $dados + ['imagem' => $this->imagem()])->assertSessionHasNoErrors();
        $sapatilha = Sapatilha::where('nome', $dados['nome'])->firstOrFail();
        $idOriginal = $sapatilha->imagem_public_id;

        $this->get(route('admin.sapatilhas.index'))->assertOk()->assertSee($sapatilha->nome);
        $this->get(route('admin.sapatilhas.show', $sapatilha))->assertOk()->assertSee($sapatilha->nome);
        $this->get(route('admin.sapatilhas.edit', $sapatilha))->assertOk();
        $this->put(route('admin.sapatilhas.update', $sapatilha), array_replace($dados, [
            'preco' => '89,90', 'stock' => 0, 'imagem' => $this->imagem(),
        ]))->assertSessionHasNoErrors();

        $sapatilha->refresh();
        $this->assertSame('89.90', $sapatilha->preco);
        $this->assertFalse($sapatilha->disponivel());
        $this->assertNotSame($idOriginal, $sapatilha->imagem_public_id);
        Storage::disk('public')->assertMissing(substr($idOriginal, 6));
        Storage::disk('public')->assertExists(substr($sapatilha->imagem_public_id, 6));

        $this->delete(route('admin.sapatilhas.destroy', $sapatilha))->assertRedirect(route('admin.sapatilhas.index'));
        $this->assertModelMissing($sapatilha);
        Storage::disk('public')->assertMissing(substr($sapatilha->imagem_public_id, 6));
    }

    public function test_a_sapatilha_rejeita_preco_stock_marca_e_ficheiro_invalidos(): void
    {
        $this->comoAdmin();
        $dados = array_replace($this->dadosSapatilha(Marca::factory()->create()), [
            'preco' => '-3.5',
            'stock' => -1,
            'marca_id' => 99999,
            'imagem' => UploadedFile::fake()->create('imagem.svg', 20, 'image/svg+xml'),
        ]);
        $this->post(route('admin.sapatilhas.store'), $dados)
            ->assertSessionHasErrors(['preco', 'stock', 'marca_id', 'imagem']);
        $this->assertDatabaseCount('sapatilhas', 0);
    }

    public function test_uma_falha_no_servico_de_imagens_preserva_o_registo(): void
    {
        $this->comoAdmin();
        $sapatilha = Sapatilha::factory()->create();
        $this->mock(ArmazenamentoImagem::class, function (MockInterface $servico): void {
            $servico->shouldReceive('guardar')->once()->andThrow(new RuntimeException('Falha simulada.'));
        });

        $this->put(route('admin.sapatilhas.update', $sapatilha), $this->dadosSapatilha($sapatilha->marca) + [
            'imagem' => $this->imagem(),
        ])->assertSessionHasErrors('imagem');

        $this->assertSame($sapatilha->nome, $sapatilha->fresh()->nome);
        $this->assertSame($sapatilha->imagem_url, $sapatilha->fresh()->imagem_url);
    }

    public function test_remove_a_imagem_nova_se_a_base_de_dados_recusar_a_escrita(): void
    {
        $marca = Marca::factory()->create();
        $dados = $this->dadosSapatilha($marca);
        $marca->delete();
        $id = 'sole/catalogo/imagem-de-ensaio';
        $this->mock(ArmazenamentoImagem::class, function (MockInterface $servico) use ($id): void {
            $servico->shouldReceive('guardar')->once()->andReturn([
                'imagem_url' => 'https://res.cloudinary.com/demo/image/upload/ensaio.jpg',
                'imagem_public_id' => $id,
            ]);
            $servico->shouldReceive('limpar')->once()->with($id);
        });

        $this->expectException(QueryException::class);
        app(ImagensCatalogo::class)->guardar(new Sapatilha, $dados, $this->imagem());
    }

    private function comoAdmin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    private function dadosSapatilha(Marca $marca): array
    {
        return [
            'nome' => 'Sapatilha de teste', 'marca_id' => $marca->id,
            'descricao' => 'Descrição detalhada de uma sapatilha para exercício.',
            'preco' => '99.00', 'cor' => 'Branco', 'genero' => 'unissexo', 'categoria' => 'training', 'stock' => 12,
        ];
    }

    private function imagem(): UploadedFile
    {
        return UploadedFile::fake()->image('imagem.jpg', 160, 160);
    }
}
