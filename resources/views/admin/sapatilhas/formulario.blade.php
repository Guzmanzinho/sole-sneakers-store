@php($titulo = $sapatilha->exists ? 'Editar sapatilha' : 'Nova sapatilha')
<x-admin-layout :titulo="$titulo">
    <div class="admin-cabecalho"><h1>{{ $titulo }}</h1><a href="{{ route('admin.sapatilhas.index') }}">Voltar às sapatilhas</a></div>
    @if($marcas->isEmpty())
        <div class="admin-painel"><p>Crie uma marca para poder adicionar sapatilhas.</p><a class="botao botao-escuro" href="{{ route('admin.marcas.create') }}">Criar marca</a></div>
    @else
        <form class="admin-painel formulario" method="POST" enctype="multipart/form-data" action="{{ $sapatilha->exists ? route('admin.sapatilhas.update', $sapatilha) : route('admin.sapatilhas.store') }}">
            @csrf @if($sapatilha->exists) @method('PUT') @endif
            <div class="formulario-grelha">
                <x-campo nome="nome" rotulo="Nome"><input id="nome" name="nome" value="{{ old('nome', $sapatilha->nome) }}" required minlength="3" maxlength="150"></x-campo>
                <x-campo nome="marca_id" rotulo="Marca"><select id="marca_id" name="marca_id" required><option value="">Selecionar marca</option>@foreach($marcas as $marca)<option value="{{ $marca->id }}" @selected(old('marca_id', $sapatilha->marca_id) == $marca->id)>{{ $marca->nome }}</option>@endforeach</select></x-campo>
                <x-campo nome="preco" rotulo="Preço (€)"><input id="preco" name="preco" value="{{ old('preco', $sapatilha->preco) }}" inputmode="decimal" required maxlength="11" placeholder="99,90"></x-campo>
                <x-campo nome="stock" rotulo="Stock"><input id="stock" name="stock" value="{{ old('stock', $sapatilha->stock ?? 0) }}" type="number" required min="0" max="999999"></x-campo>
                <x-campo nome="cor" rotulo="Cor"><input id="cor" name="cor" value="{{ old('cor', $sapatilha->cor) }}" required maxlength="90"></x-campo>
                <x-campo nome="genero" rotulo="Género"><select id="genero" name="genero" required><option value="">Selecionar género</option>@foreach(\App\Models\Sapatilha::GENEROS as $valor => $rotulo)<option value="{{ $valor }}" @selected(old('genero', $sapatilha->genero) === $valor)>{{ $rotulo }}</option>@endforeach</select></x-campo>
                <x-campo nome="categoria" rotulo="Categoria"><select id="categoria" name="categoria" required><option value="">Selecionar categoria</option>@foreach(\App\Models\Sapatilha::CATEGORIAS as $valor => $rotulo)<option value="{{ $valor }}" @selected(old('categoria', $sapatilha->categoria) === $valor)>{{ $rotulo }}</option>@endforeach</select></x-campo>
            </div>
            <x-campo nome="descricao" rotulo="Descrição"><textarea id="descricao" name="descricao" required minlength="10" maxlength="4000" rows="5">{{ old('descricao', $sapatilha->descricao) }}</textarea></x-campo>
            @include('admin.partials.imagem', ['modelo' => $sapatilha])
            <button type="submit" class="botao botao-escuro">{{ $sapatilha->exists ? 'Guardar alterações' : 'Criar sapatilha' }}</button>
        </form>
    @endif
</x-admin-layout>
