@props(['titulo'])
<x-pagina :titulo="$titulo" class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('inicio') }}" class="wordmark" aria-label="SOLE, início">SOLE<span>.</span></a>
            <nav aria-label="Administração">
                <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Visão geral</a>
                <a href="{{ route('admin.sapatilhas.index') }}" @if(request()->routeIs('admin.sapatilhas.*')) aria-current="page" @endif>Sapatilhas</a>
                <a href="{{ route('admin.marcas.index') }}" @if(request()->routeIs('admin.marcas.*')) aria-current="page" @endif>Marcas</a>
            </nav>
            <div class="admin-sidebar-account">
                <a href="{{ route('inicio') }}">Ver a loja</a>
                <a href="{{ route('profile.edit') }}">A minha conta</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Terminar sessão</button></form>
            </div>
        </aside>
        <main id="conteudo" class="admin-conteudo">
            <div class="admin-barra"><a href="{{ route('admin.dashboard') }}">Administração</a><span>{{ auth()->user()->name }}</span></div>
            <x-alertas />
            {{ $slot }}
        </main>
    </div>
</x-pagina>
