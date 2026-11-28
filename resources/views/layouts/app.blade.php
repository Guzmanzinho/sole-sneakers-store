<x-pagina titulo="A minha conta" class="conta-page">
    <x-navegacao-loja />
    <main id="conteudo" class="conta-conteudo content-width">
        @isset($header)<header>{{ $header }}</header>@endisset
        <x-alertas />
        {{ $slot }}
    </main>
    <x-rodape />
</x-pagina>
