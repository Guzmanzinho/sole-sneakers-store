<x-pagina class="auth-page">
    <x-navegacao-loja />
    <main id="conteudo" class="auth-shell">
        <div class="auth-imagem"><img src="{{ asset('catalogo/madeira.webp') }}" alt="" width="1500" height="750"></div>
        <div class="auth-painel">
            @isset($titulo)<h1>{{ $titulo }}</h1>@endisset
            {{ $slot }}
        </div>
    </main>
    <x-rodape />
</x-pagina>
