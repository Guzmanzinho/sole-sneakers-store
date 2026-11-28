<x-admin-layout titulo="Gestão de sapatilhas">
    <div class="admin-cabecalho"><h1>Gestão de sapatilhas</h1><a class="botao botao-escuro" href="{{ route('admin.sapatilhas.create') }}">Nova sapatilha</a></div>
    <form class="admin-pesquisa" action="{{ route('admin.sapatilhas.index') }}" method="GET">
        <label class="sr-only" for="admin-q">Procurar sapatilhas</label>
        <input id="admin-q" name="q" value="{{ request('q') }}" placeholder="Procurar sapatilhas" maxlength="100">
        <button class="botao" type="submit">Procurar</button>
    </form>
    @if($sapatilhas->isEmpty())
        <p class="estado-vazio">Não foram encontradas sapatilhas.</p>
    @else
        <div class="tabela-wrap" tabindex="0" role="region" aria-label="Lista de sapatilhas">
            <table><thead><tr><th>Sapatilha</th><th>Marca</th><th>Preço</th><th>Stock</th><th>Ações</th></tr></thead><tbody>
                @foreach($sapatilhas as $sapatilha)
                    <tr>
                        <th scope="row"><a href="{{ route('admin.sapatilhas.show', $sapatilha) }}">{{ $sapatilha->nome }}</a></th>
                        <td>{{ $sapatilha->marca->nome }}</td><td>{{ $sapatilha->precoFormatado() }}</td><td>{{ $sapatilha->stock }}</td>
                        <td><a href="{{ route('admin.sapatilhas.edit', $sapatilha) }}">Editar <span class="sr-only">{{ $sapatilha->nome }}</span></a></td>
                    </tr>
                @endforeach
            </tbody></table>
        </div>
    @endif
    {{ $sapatilhas->links() }}
</x-admin-layout>
