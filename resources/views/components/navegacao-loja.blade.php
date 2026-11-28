@php
    $ligacoes = [
        ['inicio', 'Início'],
        ['sapatilhas.index', 'Sapatilhas'],
        ['marcas.index', 'Marcas'],
        ['contactos', 'Contactos'],
    ];
@endphp
<header class="site-header">
    @if(config('sole.demo'))
        <p class="topline">Projeto académico · Catálogo de demonstração</p>
    @endif
    <div class="site-nav content-width">
        <a href="{{ route('inicio') }}" class="wordmark" aria-label="SOLE, início">SOLE<span>.</span></a>
        <nav class="nav-principal" aria-label="Navegação principal">
            @foreach($ligacoes as [$rota, $rotulo])
                <a href="{{ route($rota) }}" @if(request()->routeIs($rota)) aria-current="page" @endif>{{ $rotulo }}</a>
            @endforeach
        </nav>
        <div class="nav-acoes">
            <a class="icone-link" href="{{ route('sapatilhas.index') }}#pesquisa" aria-label="Procurar sapatilhas"><i data-lucide="search" aria-hidden="true">⌕</i></a>
            @can('usar-favoritos')
                <a class="icone-link" href="{{ route('favoritos.index') }}" aria-label="Favoritos" @if(request()->routeIs('favoritos.*')) aria-current="page" @endif><i data-lucide="heart" aria-hidden="true">♡</i></a>
            @endcan
            @guest
                <a class="conta-link" href="{{ route('login') }}">Iniciar sessão</a>
            @else
                <details class="menu-conta">
                    <summary class="conta-link"><span>{{ auth()->user()->name }}</span><i data-lucide="chevron-down" aria-hidden="true"></i></summary>
                    <div class="menu-popover">
                        <a href="{{ route('profile.edit') }}">A minha conta</a>
                        @can('administrar')<a href="{{ route('admin.dashboard') }}">Administração</a>@endcan
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Terminar sessão</button></form>
                    </div>
                </details>
            @endguest
            <details class="menu-movel">
                <summary class="icone-link" aria-label="Menu"><i data-lucide="menu" aria-hidden="true">☰</i></summary>
                <nav class="menu-popover" aria-label="Navegação móvel">
                    @foreach($ligacoes as [$rota, $rotulo])
                        <a href="{{ route($rota) }}" @if(request()->routeIs($rota)) aria-current="page" @endif>{{ $rotulo }}</a>
                    @endforeach
                    @guest<a href="{{ route('login') }}">Iniciar sessão</a><a href="{{ route('register') }}">Criar conta</a>@endguest
                </nav>
            </details>
        </div>
    </div>
</header>
