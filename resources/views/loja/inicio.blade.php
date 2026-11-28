<x-loja>
    <section class="hero" @if($destaque) data-destaque="{{ $destaque->slug }}" @endif>
        <div class="content-width hero-grelha">
            <div class="hero-texto">
                <h1 data-hero-anim>Mais do que<br><em>sapatilhas.</em></h1>
                <p data-hero-anim>Da rua à pista. Encontre o próximo par na seleção SOLE.</p>
                <div class="botoes" data-hero-anim>
                    <a class="botao botao-escuro" href="{{ route('sapatilhas.index') }}">Explorar catálogo</a>
                    @if($destaque)<a class="botao botao-linha" href="{{ route('sapatilhas.show', $destaque->slug) }}">Ver destaque</a>@endif
                </div>
            </div>
            @if($destaque)
                <figure class="hero-produto" data-hero-anim>
                    <x-imagem-catalogo :src="$destaque->imagem_url" :alt="$destaque->nome.' em '.$destaque->cor" :largura="900" :prioritaria="true" />
                    <figcaption>
                        <div><span>{{ $destaque->marca->nome }}</span><a href="{{ route('sapatilhas.show', $destaque->slug) }}">{{ $destaque->nome }}</a><small>{{ \Illuminate\Support\Str::limit($destaque->descricao, 105) }}</small></div>
                        <strong>{{ $destaque->precoFormatado() }}</strong>
                    </figcaption>
                </figure>
            @else
                <div class="hero-vazio"><p>A coleção está a ser preparada.</p></div>
            @endif
        </div>
    </section>

    <section class="content-width secao" aria-labelledby="novidades">
        <div class="secao-cabecalho"><h2 id="novidades">Novidades<span>.</span></h2><a class="link-texto" href="{{ route('sapatilhas.index', ['ordem' => 'recentes']) }}">Ver todas</a></div>
        @if($novidades->isEmpty())
            <p class="estado-vazio">A coleção ainda não tem sapatilhas.</p>
        @else
            <div class="grelha-produtos grelha-novidades">
                @foreach($novidades as $sapatilha)<x-cartao-sapatilha :sapatilha="$sapatilha" />@endforeach
            </div>
        @endif
    </section>

    @if($categorias->isNotEmpty())
        <section class="content-width secao secao-categorias" aria-labelledby="categorias">
            <div class="secao-cabecalho"><h2 id="categorias">Explore por categoria</h2></div>
            <nav class="grelha-categorias" aria-label="Categorias de sapatilhas">
                @foreach(\App\Models\Sapatilha::CATEGORIAS as $categoria => $nome)
                    @if($categorias->contains($categoria))
                        <a class="categoria-link" href="{{ route('sapatilhas.index', ['categoria' => $categoria]) }}">{{ $nome }} <i data-lucide="chevron-right" aria-hidden="true"></i></a>
                    @endif
                @endforeach
            </nav>
        </section>
    @endif

    <section class="content-width secao editorial" aria-labelledby="editorial">
        <img src="{{ asset('catalogo/madeira.webp') }}" alt="Sapatilhas claras nas escadas de pedra vulcânica da Madeira" width="1500" height="750" loading="lazy">
        <div>
            <p class="sobretitulo">Cultura sneaker</p>
            <h2 id="editorial">Entre ruas<br>e ladeiras.</h2>
            <p>No Funchal, o percurso muda a cada esquina. A cidade encontra-se a pé, entre calçada, degraus e pedra vulcânica.</p>
        </div>
    </section>

    @if($marcas->isNotEmpty())
        <section class="content-width secao secao-marcas" aria-labelledby="marcas">
            <div class="secao-cabecalho"><h2 id="marcas">As marcas<span>.</span></h2><a class="link-texto" href="{{ route('marcas.index') }}">Ver todas</a></div>
            <div class="faixa-marcas">
                @foreach($marcas as $marca)<a href="{{ route('marcas.show', $marca->slug) }}">{{ $marca->nome }}</a>@endforeach
            </div>
        </section>
    @endif
</x-loja>
