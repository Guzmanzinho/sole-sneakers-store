<x-loja titulo="Sapatilhas">
    <section class="content-width secao pagina-inicio">
        <div class="cabecalho-pagina"><h1>Sapatilhas<span>.</span></h1><p>Encontre o seu próximo par por marca, categoria ou disponibilidade.</p></div>

        <form id="pesquisa" class="filtros" action="{{ route('sapatilhas.index') }}" method="GET">
            <x-campo nome="q" rotulo="Pesquisar">
                <input type="search" id="q" name="q" value="{{ $filtros['q'] ?? '' }}" placeholder="Nome da sapatilha" maxlength="100">
            </x-campo>
            <x-campo nome="marca" rotulo="Marca">
                <select id="marca" name="marca"><option value="">Todas</option>
                    @foreach($marcas as $marca)<option value="{{ $marca->slug }}" @selected(($filtros['marca'] ?? '') === $marca->slug)>{{ $marca->nome }}</option>@endforeach
                </select>
            </x-campo>
            <x-campo nome="genero" rotulo="Género">
                <select id="genero" name="genero"><option value="">Todos</option>
                    @foreach(\App\Models\Sapatilha::GENEROS as $valor => $nome)<option value="{{ $valor }}" @selected(($filtros['genero'] ?? '') === $valor)>{{ $nome }}</option>@endforeach
                </select>
            </x-campo>
            <x-campo nome="categoria" rotulo="Categoria">
                <select id="categoria" name="categoria"><option value="">Todas</option>
                    @foreach(\App\Models\Sapatilha::CATEGORIAS as $valor => $nome)<option value="{{ $valor }}" @selected(($filtros['categoria'] ?? '') === $valor)>{{ $nome }}</option>@endforeach
                </select>
            </x-campo>
            <x-campo nome="disponibilidade" rotulo="Disponibilidade">
                <select id="disponibilidade" name="disponibilidade"><option value="">Todas</option>
                    <option value="disponivel" @selected(($filtros['disponibilidade'] ?? '') === 'disponivel')>Disponíveis</option>
                    <option value="esgotada" @selected(($filtros['disponibilidade'] ?? '') === 'esgotada')>Esgotadas</option>
                </select>
            </x-campo>
            @if(isset($filtros['ordem']))<input type="hidden" name="ordem" value="{{ $filtros['ordem'] }}">@endif
            <button type="submit" class="botao botao-escuro">Aplicar</button>
        </form>
        @if($errors->any())<p class="alerta alerta-erro" role="alert">{{ $errors->first() }}</p>@endif
        <div class="catalogo-barra">
            <div><strong>{{ $sapatilhas->total() }}</strong> {{ $sapatilhas->total() === 1 ? 'resultado' : 'resultados' }}
                @if(collect($filtros)->except('page')->filter()->isNotEmpty())<a class="limpar" href="{{ route('sapatilhas.index') }}">Limpar filtros</a>@endif
            </div>
            <div class="ordenacao" aria-label="Ordenar">
                @foreach(['recentes' => 'Novidades', 'preco-asc' => 'Preço crescente', 'preco-desc' => 'Preço decrescente'] as $valor => $nome)
                    <a class="botao botao-ordem" @if(($filtros['ordem'] ?? 'recentes') === $valor) aria-current="true" @endif
                        href="{{ route('sapatilhas.index', array_merge(\Illuminate\Support\Arr::except($filtros, ['page']), ['ordem' => $valor])) }}">{{ $nome }}</a>
                @endforeach
            </div>
        </div>
        @if($sapatilhas->isEmpty())
            <div class="estado-vazio"><h2>Não foram encontradas sapatilhas.</h2><p>Experimente outra pesquisa ou limpe os filtros.</p><a class="botao botao-linha" href="{{ route('sapatilhas.index') }}">Ver todo o catálogo</a></div>
        @else
            <div class="grelha-produtos" id="resultados" aria-label="Sapatilhas encontradas">
                @foreach($sapatilhas as $sapatilha)<x-cartao-sapatilha :sapatilha="$sapatilha" />@endforeach
            </div>
        @endif
        <div class="paginacao">{{ $sapatilhas->links() }}</div>
    </section>
    <x-destaque :sapatilha="$destaque" />
</x-loja>
