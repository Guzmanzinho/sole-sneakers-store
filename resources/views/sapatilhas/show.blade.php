<x-loja :titulo="$sapatilha->nome">
    <div class="content-width secao pagina-inicio">
        <nav class="breadcrumb" aria-label="Percurso"><a href="{{ route('inicio') }}">Início</a><span aria-hidden="true">/</span><a href="{{ route('sapatilhas.index') }}">Sapatilhas</a><span aria-hidden="true">/</span><span aria-current="page">{{ $sapatilha->nome }}</span></nav>
        <section class="produto-detalhe">
            <figure class="detalhe-foto">
                <x-imagem-catalogo :src="$sapatilha->imagem_url" :alt="$sapatilha->nome.' em '.$sapatilha->cor" :largura="1100" :prioritaria="true" />
                @if($sapatilha->temImagemIlustrativa())<figcaption>Imagem ilustrativa</figcaption>@endif
            </figure>
            <div class="detalhe-texto">
                <a href="{{ route('marcas.show', $sapatilha->marca->slug) }}" class="sobretitulo link-texto">{{ $sapatilha->marca->nome }}</a>
                <h1>{{ $sapatilha->nome }}</h1>
                <p class="detalhe-preco">{{ $sapatilha->precoFormatado() }}</p>
                <p class="estado-stock {{ $sapatilha->disponivel() ? 'em-stock' : 'sem-stock' }}">
                    {{ $sapatilha->disponivel() ? 'Disponível · '.$sapatilha->stock.($sapatilha->stock === 1 ? ' par' : ' pares') : 'Esgotada' }}
                </p>
                <p class="texto-entrada">{{ $sapatilha->descricao }}</p>
                <dl class="ficha">
                    <div><dt>Cor</dt><dd>{{ $sapatilha->cor }}</dd></div>
                    <div><dt>Género</dt><dd>{{ \App\Models\Sapatilha::GENEROS[$sapatilha->genero] }}</dd></div>
                    <div><dt>Categoria</dt><dd><a href="{{ route('sapatilhas.index', ['categoria' => $sapatilha->categoria]) }}">{{ \App\Models\Sapatilha::CATEGORIAS[$sapatilha->categoria] }}</a></dd></div>
                </dl>
                <x-favorito :sapatilha="$sapatilha" :com-texto="true" />
                @can('administrar')<a href="{{ route('admin.sapatilhas.edit', $sapatilha) }}" class="botao botao-linha">Editar sapatilha</a>@endcan
            </div>
        </section>
    </div>
    @if($relacionadas->isNotEmpty())
        <section class="content-width secao relacionadas" aria-labelledby="relacionadas">
            <div class="secao-cabecalho"><h2 id="relacionadas">Sapatilhas relacionadas</h2></div>
            <div class="grelha-produtos">@foreach($relacionadas as $relacionada)<x-cartao-sapatilha :sapatilha="$relacionada" />@endforeach</div>
        </section>
    @endif
    <x-destaque :sapatilha="$destaque" />
</x-loja>
