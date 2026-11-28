<x-admin-layout titulo="Gestão de marcas">
    <div class="admin-cabecalho"><h1>Gestão de marcas</h1><a class="botao botao-escuro" href="{{ route('admin.marcas.create') }}">Nova marca</a></div>
    <form class="admin-pesquisa" action="{{ route('admin.marcas.index') }}" method="GET">
        <label class="sr-only" for="admin-marca-q">Procurar marcas</label>
        <input id="admin-marca-q" name="q" value="{{ request('q') }}" placeholder="Procurar marcas" maxlength="100">
        <button class="botao" type="submit">Procurar</button>
    </form>
    @if($marcas->isEmpty())
        <p class="estado-vazio">Não foram encontradas marcas.</p>
    @else
        <div class="tabela-wrap" tabindex="0" role="region" aria-label="Lista de marcas">
            <table><thead><tr><th>Marca</th><th>Sapatilhas</th><th>Ações</th></tr></thead><tbody>
                @foreach($marcas as $marca)
                    <tr><th scope="row"><a href="{{ route('admin.marcas.show', $marca) }}">{{ $marca->nome }}</a></th><td>{{ $marca->sapatilhas_count }}</td><td><a href="{{ route('admin.marcas.edit', $marca) }}">Editar <span class="sr-only">{{ $marca->nome }}</span></a></td></tr>
                @endforeach
            </tbody></table>
        </div>
    @endif
    {{ $marcas->links() }}
</x-admin-layout>
