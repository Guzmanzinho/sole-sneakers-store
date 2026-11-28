<x-pagina :titulo="$titulo">
    <main id="conteudo" class="content-width secao">
        <a href="{{ route('inicio') }}" class="wordmark" aria-label="SOLE, início">SOLE<span>.</span></a>
        <div class="cabecalho-pagina mt-10"><h1>{{ $titulo }}<span>.</span></h1><p>{{ $explicacao }}</p></div>
        <a href="{{ route('inicio') }}" class="botao botao-escuro">Voltar ao início</a>
    </main>
</x-pagina>
