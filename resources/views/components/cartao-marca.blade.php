@props(['marca'])
<a class="marca-cartao" href="{{ route('marcas.show', $marca->slug) }}">
    <div class="marca-foto">
        <x-imagem-catalogo :src="$marca->imagem_url" :alt="'Seleção '.$marca->nome" :largura="480" />
    </div>
    <div class="marca-info">
        <h2>{{ $marca->nome }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($marca->descricao, 125) }}</p>
        <span>{{ $marca->sapatilhas_count }} {{ $marca->sapatilhas_count === 1 ? 'sapatilha' : 'sapatilhas' }}</span>
    </div>
</a>
