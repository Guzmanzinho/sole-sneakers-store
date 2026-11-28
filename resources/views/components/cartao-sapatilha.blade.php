@props(['sapatilha'])
<article class="produto-cartao" data-produto="{{ $sapatilha->slug }}">
    <div class="produto-foto">
        <a href="{{ route('sapatilhas.show', $sapatilha->slug) }}" aria-label="Ver {{ $sapatilha->nome }}">
            <x-imagem-catalogo :src="$sapatilha->imagem_url" :alt="$sapatilha->nome.' em '.$sapatilha->cor" :largura="480" />
        </a>
        @unless($sapatilha->disponivel())<span class="produto-estado">Esgotada</span>@endunless
        <div class="produto-favorito"><x-favorito :sapatilha="$sapatilha" /></div>
    </div>
    <div class="produto-info">
        <div><p>{{ $sapatilha->marca->nome }} <span>· {{ \App\Models\Sapatilha::CATEGORIAS[$sapatilha->categoria] }}</span></p>
            <h3><a href="{{ route('sapatilhas.show', $sapatilha->slug) }}">{{ $sapatilha->nome }}</a></h3>
            @if($sapatilha->disponivel())<p class="produto-disponivel">Disponível</p>@endif
        </div>
        <strong>{{ $sapatilha->precoFormatado() }}</strong>
    </div>
</article>
