@props(['sapatilha', 'comTexto' => false])
@php
    $classe = $comTexto ? 'botao botao-linha favorito-detalhe' : 'botao-favorito';
@endphp
@guest
    <a class="{{ $classe }}" href="{{ route('favoritos.index') }}" aria-label="Iniciar sessão para guardar {{ $sapatilha->nome }}">
        <i data-lucide="heart" aria-hidden="true">♡</i>@if($comTexto)<span>Iniciar sessão para guardar</span>@endif
    </a>
@else
    @can('usar-favoritos')
    @php
        $guardada = auth()->user()->loadMissing('favoritos:id')->favoritos->contains($sapatilha->id);
        $rotulo = $guardada ? 'Remover dos favoritos' : 'Adicionar aos favoritos';
    @endphp
    <form method="POST" action="{{ route($guardada ? 'favoritos.destroy' : 'favoritos.store', $sapatilha->slug) }}" class="form-favorito">
        @csrf @if($guardada) @method('DELETE') @endif
        <button type="submit" class="{{ $classe }}" aria-label="{{ $rotulo }}: {{ $sapatilha->nome }}" title="{{ $rotulo }}" @if($guardada) data-guardada @endif>
            <i data-lucide="heart" aria-hidden="true">{{ $guardada ? '♥' : '♡' }}</i>@if($comTexto)<span>{{ $rotulo }}</span>@endif
        </button>
    </form>
    @endcan
@endguest
