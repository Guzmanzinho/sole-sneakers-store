<?php

namespace Database\Seeders;

use App\Models\Marca;
use App\Models\Sapatilha;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $colecoes = [
            'Adidas' => ['Modelos de linhas baixas, superfícies de camurça e cores que remetem para as bancadas e para as pistas de atletismo.', 1],
            'ASICS' => ['Silhuetas técnicas de malha com sobreposições de grande contraste. A coleção combina corrida e referências de arquivo.', 2],
            'Nike' => ['Modelos de perfil baixo e de cano médio, com referências aos campos de jogo e aos percursos pela cidade.', 3],
            'Converse' => ['A lona, as biqueiras de borracha e os perfis simples dão forma a uma seleção de clássicos para o dia a dia.', 4],
            'Reebok' => ['Uma seleção que cruza formas de campo, painéis resistentes e solas de aspeto retro.', 5],
            'Vans' => ['Perfis de skate em camurça e lona, com solas planas pensadas para acompanhar o movimento.', 6],
            'New Balance' => ['Propostas de corrida e uso diário com malhas abertas, formas arredondadas e tons minerais.', 8],
            'Puma' => ['Do calçado de pista aos perfis de campo, a seleção combina materiais texturados e apontamentos de cor.', 12],
        ];

        $marcas = [];
        foreach ($colecoes as $nome => [$descricao, $imagem]) {
            $marcas[$nome] = Marca::firstOrCreate(['slug' => Str::slug($nome)], [
                'nome' => $nome,
                'descricao' => $descricao,
                'imagem_url' => $this->imagem($imagem),
            ]);
        }

        $modelos = [
            ['Adidas', 'Terrace 01 Forest', 'Creme e verde', 'unissexo', 'lifestyle', 99.90, 12, 'Uma silhueta baixa em camurça e pele, com um painel verde profundo e sola de borracha natural.'],
            ['ASICS', 'Metro Mesh Silver', 'Prateado', 'unissexo', 'running', 139.90, 8, 'Malha aberta e painéis metalizados numa sapatilha de corrida com uma base larga e estável.'],
            ['Nike', 'Court 04 Marinho', 'Creme e azul-marinho', 'homem', 'lifestyle', 109.90, 6, 'Pele texturada, biqueira perfurada e contraste azul-marinho inspirado nos campos de jogo.'],
            ['Converse', 'Canvas High Noite', 'Preto e cru', 'unissexo', 'lifestyle', 74.90, 15, 'Lona preta de cano alto, costuras claras e uma biqueira de borracha em tom cru.'],
            ['Reebok', 'Full Court Tangerina', 'Branco e laranja', 'homem', 'basketball', 119.90, 0, 'Cano médio com painéis perfurados e uma sola de borracha laranja para um contraste nítido.'],
            ['Vans', 'Deck Suede Areia', 'Areia', 'unissexo', 'skate', 79.90, 11, 'Corte baixo de camurça com atacadores claros e sola vulcanizada para a prancha e para a rua.'],
            ['ASICS', 'Nightrun Lima', 'Cinza e lima', 'homem', 'running', 154.90, 9, 'Estrutura de malha cinzenta com reforços de apoio e detalhes em lima, inspirada na corrida noturna.'],
            ['New Balance', 'Archive 82 Vinho', 'Creme e bordeaux', 'unissexo', 'lifestyle', 119.90, 5, 'Camurça e malha em tons quentes sobre uma sola robusta de inspiração retro.'],
            ['New Balance', 'Soft Pace Lavanda', 'Lavanda e cinza', 'mulher', 'lifestyle', 129.90, 12, 'Uma combinação discreta de malha, camurça lilás e uma sola com volumes arredondados.'],
            ['Nike', 'Court 06 Royal', 'Branco e azul', 'unissexo', 'lifestyle', 114.90, 10, 'Os painéis em azul vivo destacam-se sobre uma base branca de couro e borracha.'],
            ['Nike', 'Elevate Ember', 'Preto e vermelho', 'homem', 'basketball', 169.90, 7, 'Uma construção de malha escura e sola de perfil robusto rematada a vermelho.'],
            ['Puma', 'Terra Sálvia', 'Verde sálvia', 'unissexo', 'training', 109.90, 4, 'Uma construção de malha e camurça com tração marcada e tonalidades minerais.'],
            ['Adidas', 'Terrace 02 Carvão', 'Preto e branco', 'unissexo', 'lifestyle', 94.90, 16, 'Perfil baixo de camurça preta, aplicado sobre uma sola clássica de borracha natural.'],
            ['New Balance', 'Soft Pace Rosa', 'Rosa velho', 'mulher', 'running', 134.90, 0, 'A malha em rosa suave alia ventilação a um apoio estável durante o movimento.'],
            ['Reebok', 'Club Linha Atlântica', 'Creme e verde-petróleo', 'mulher', 'lifestyle', 89.90, 7, 'Linhas de campo e painéis verde-petróleo sobre uma pele de tom creme.'],
            ['Converse', 'Canvas High Natural', 'Cru', 'unissexo', 'lifestyle', 74.90, 19, 'Lona de tom natural e cano alto, com uma sola que acompanha o perfil original da coleção.'],
            ['Nike', 'Elevate Uva', 'Creme e violeta', 'mulher', 'basketball', 149.90, 6, 'Cano subido, gola almofadada e blocos de cor violeta de inspiração desportiva.'],
            ['Vans', 'Deck Suede Oceano', 'Azul-marinho e branco', 'unissexo', 'skate', 84.90, 12, 'Camurça azul, sola clara e reforços nas zonas que mais contactam com a prancha.'],
            ['ASICS', 'Metro Mesh Coral', 'Prateado e coral', 'mulher', 'running', 144.90, 14, 'A malha prateada combina com apontamentos coral e uma entressola de desenho fluido.'],
            ['Puma', 'Track 78 Cacau', 'Castanho e bege', 'unissexo', 'lifestyle', 99.90, 0, 'Camurça de tom cacau, sola dentada e uma silhueta fina inspirada na pista.'],
            ['New Balance', 'Everyday Musgo', 'Verde musgo e creme', 'homem', 'lifestyle', 119.90, 11, 'Um par com malha e camurça verde musgo e sola espessa de linha contínua.'],
            ['Reebok', 'Club Cinza Névoa', 'Cinza e branco', 'unissexo', 'lifestyle', 92.90, 9, 'Uma sapatilha discreta em cinzento suave com pele perfurada e base de borracha branca.'],
            ['Nike', 'Full Court Grafite', 'Branco e preto', 'homem', 'basketball', 129.90, 8, 'Corte baixo, base reforçada e contraste clássico entre branco e preto.'],
            ['ASICS', 'Serra Run Laranja', 'Laranja e cinza', 'unissexo', 'running', 159.90, 5, 'Malha laranja ventilada, painéis cinzentos e sola com relevo para diferentes superfícies.'],
            ['Vans', 'Deck Suede Rubi', 'Bordeaux e creme', 'unissexo', 'skate', 86.90, 10, 'Uma sapatilha de skate em camurça bordeaux com uma base de borracha em tom creme.'],
            ['New Balance', 'Duna 92', 'Bege areia', 'mulher', 'lifestyle', 124.90, 17, 'A malha em tom areia e a entressola esculpida dão profundidade a uma combinação monocromática.'],
            ['Puma', 'Studio Flex Noite', 'Preto', 'unissexo', 'training', 89.90, 13, 'Malha leve e sola flexível numa silhueta discreta para sessões de treino.'],
            ['ASICS', 'Metro Mesh Cobalto', 'Cinza e azul cobalto', 'unissexo', 'running', 149.90, 16, 'Uma interpretação técnica do corredor de arquivo, com painéis metalizados e apontamentos em azul cobalto.'],
        ];

        foreach ($modelos as $indice => [$marca, $nome, $cor, $genero, $categoria, $preco, $stock, $descricao]) {
            Sapatilha::firstOrCreate(['slug' => Str::slug($nome)], [
                'marca_id' => $marcas[$marca]->id, 'nome' => $nome, 'descricao' => $descricao, 'cor' => $cor, 'genero' => $genero,
                'categoria' => $categoria, 'preco' => $preco, 'stock' => $stock,
                'imagem_url' => $this->imagem($indice + 1), 'created_at' => now()->subDays(27 - $indice),
            ]);
        }
    }

    private function imagem(int $indice): string
    {
        return sprintf('/catalogo/%02d.webp', $indice);
    }
}
