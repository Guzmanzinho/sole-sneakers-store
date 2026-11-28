<x-loja :titulo="$marca->nome">
    <div class="content-width secao pagina-inicio">
        <nav class="breadcrumb" aria-label="Percurso"><a href="{{ route('inicio') }}">Início</a><span aria-hidden="true">/</span><a href="{{ route('marcas.index') }}">Marcas</a><span aria-hidden="true">/</span><span aria-current="page">{{ $marca->nome }}</span></nav>
        <section class="marca-detalhe">
            <div>
                <p class="sobretitulo">{{ $marca->sapatilhas_count }} {{ $marca->sapatilhas_count === 1 ? 'sapatilha' : 'sapatilhas' }} no catálogo</p>
                <h1>{{ $marca->nome }}<span>.</span></h1><p class="texto-entrada">{{ $marca->descricao }}</p>
                @can('administrar')<a class="botao botao-linha" href="{{ route('admin.marcas.edit', $marca) }}">Editar marca</a>@endcan
            </div>
            <x-imagem-catalogo :src="$marca->imagem_url" :alt="'Imagem da coleção '.$marca->nome" :largura="960" :prioritaria="true" />
        </section>
    </div>
    <section class="content-width secao">
        <div class="secao-cabecalho"><h2>Sapatilhas da marca</h2></div>
        @if($sapatilhas->isEmpty())
            <div class="estado-vazio"><p>Esta marca ainda não tem sapatilhas no catálogo.</p><a class="botao botao-linha" href="{{ route('sapatilhas.index') }}">Explorar catálogo</a></div>
        @else
            <div class="grelha-produtos" id="sapatilhas-da-marca">
                @foreach($sapatilhas as $sapatilha)<x-cartao-sapatilha :sapatilha="$sapatilha" />@endforeach
            </div>
        @endif
        <div class="paginacao">{{ $sapatilhas->links() }}</div>
    </section>
    <x-destaque :sapatilha="$destaque" />
</x-loja>
