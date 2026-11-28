<x-admin-layout :titulo="$sapatilha->nome">
    <div class="admin-cabecalho"><div><a href="{{ route('admin.sapatilhas.index') }}">Sapatilhas</a><h1>{{ $sapatilha->nome }}</h1></div><a class="botao botao-escuro" href="{{ route('admin.sapatilhas.edit', $sapatilha) }}">Editar sapatilha</a></div>
    <div class="admin-painel admin-detalhe">
        <x-imagem-catalogo :src="$sapatilha->imagem_url" :alt="$sapatilha->nome" :largura="480" />
        <div>
            <p class="texto-entrada">{{ $sapatilha->descricao }}</p>
            <dl class="ficha">
                <div><dt>Marca</dt><dd><a href="{{ route('admin.marcas.show', $sapatilha->marca) }}">{{ $sapatilha->marca->nome }}</a></dd></div>
                <div><dt>Preço</dt><dd>{{ $sapatilha->precoFormatado() }}</dd></div>
                <div><dt>Stock</dt><dd>{{ $sapatilha->stock }}</dd></div>
                <div><dt>Cor</dt><dd>{{ $sapatilha->cor }}</dd></div>
                <div><dt>Género</dt><dd>{{ \App\Models\Sapatilha::GENEROS[$sapatilha->genero] }}</dd></div>
                <div><dt>Categoria</dt><dd>{{ \App\Models\Sapatilha::CATEGORIAS[$sapatilha->categoria] }}</dd></div>
            </dl>
            <x-admin-eliminar :acao="route('admin.sapatilhas.destroy', $sapatilha)" entidade="sapatilha" />
        </div>
    </div>
</x-admin-layout>
