@php($titulo = $marca->exists ? 'Editar marca' : 'Nova marca')
<x-admin-layout :titulo="$titulo">
    <div class="admin-cabecalho"><h1>{{ $titulo }}</h1><a href="{{ route('admin.marcas.index') }}">Voltar às marcas</a></div>
    <form class="admin-painel formulario" method="POST" enctype="multipart/form-data" action="{{ $marca->exists ? route('admin.marcas.update', $marca) : route('admin.marcas.store') }}">
        @csrf @if($marca->exists) @method('PUT') @endif
        <x-campo nome="nome" rotulo="Nome"><input id="nome" name="nome" value="{{ old('nome', $marca->nome) }}" required minlength="2" maxlength="120" @error('nome') aria-invalid="true" aria-describedby="nome-erro" @enderror></x-campo>
        <x-campo nome="descricao" rotulo="Descrição"><textarea id="descricao" name="descricao" required minlength="10" maxlength="4000" rows="5" @error('descricao') aria-invalid="true" aria-describedby="descricao-erro" @enderror>{{ old('descricao', $marca->descricao) }}</textarea></x-campo>
        @include('admin.partials.imagem', ['modelo' => $marca])
        <button type="submit" class="botao botao-escuro">{{ $marca->exists ? 'Guardar alterações' : 'Criar marca' }}</button>
    </form>
</x-admin-layout>
