<x-app-layout>
    <x-slot name="header"><h2>A minha conta</h2></x-slot>
    <div class="admin-painel">
        <p>Olá, {{ auth()->user()->name }}.</p>
        <div class="botoes mt-4">
            <a class="botao botao-linha" href="{{ route('profile.edit') }}">Gerir perfil</a>
            @can('usar-favoritos')<a class="botao botao-linha" href="{{ route('favoritos.index') }}">Ver favoritos</a>@endcan
            @can('administrar')<a class="botao botao-escuro" href="{{ route('admin.dashboard') }}">Abrir administração</a>@endcan
        </div>
    </div>
</x-app-layout>
