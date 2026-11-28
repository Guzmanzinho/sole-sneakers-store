@props(['sapatilha'])
@if($sapatilha)
    <aside class="content-width destaque-wrap" data-destaque="{{ $sapatilha->slug }}" aria-label="Destaque aleatório">
        <div class="destaque">
            <div class="destaque-texto">
                <p class="sobretitulo">Destaque aleatório</p>
                <h2>{{ $sapatilha->nome }}</h2>
                <p>{{ $sapatilha->marca->nome }} · {{ $sapatilha->precoFormatado() }}</p>
                <a class="botao botao-claro" href="{{ route('sapatilhas.show', $sapatilha->slug) }}">Ver sapatilha</a>
            </div>
            <x-imagem-catalogo :src="$sapatilha->imagem_url" :alt="$sapatilha->nome" :largura="540" />
        </div>
    </aside>
@endif
