<x-admin-layout :titulo="$marca->nome">
    <div class="admin-cabecalho"><div><a href="{{ route('admin.marcas.index') }}">Marcas</a><h1>{{ $marca->nome }}</h1></div><a class="botao botao-escuro" href="{{ route('admin.marcas.edit', $marca) }}">Editar marca</a></div>
    <div class="admin-painel admin-detalhe">
        <x-imagem-catalogo :src="$marca->imagem_url" :alt="'Imagem de '.$marca->nome" :largura="480" />
        <div>
            <p class="texto-entrada">{{ $marca->descricao }}</p>
            <p><strong>{{ $marca->sapatilhas_count }}</strong> {{ $marca->sapatilhas_count === 1 ? 'sapatilha associada' : 'sapatilhas associadas' }}</p>
            @if($marca->sapatilhas_count)
                <ul class="lista-admin">@foreach($sapatilhas as $sapatilha)<li><a href="{{ route('admin.sapatilhas.show', $sapatilha) }}">{{ $sapatilha->nome }}</a></li>@endforeach</ul>
                {{ $sapatilhas->links() }}
                <p>Elimine ou transfira as sapatilhas antes de eliminar esta marca.</p>
            @else
                <x-admin-eliminar :acao="route('admin.marcas.destroy', $marca)" entidade="marca" />
            @endif
        </div>
    </div>
</x-admin-layout>
