<x-loja titulo="Favoritos">
    <section class="content-width secao pagina-inicio">
        <div class="cabecalho-pagina"><h1>Favoritos<span>.</span></h1><p>Os pares guardados na sua conta.</p></div>
        @if($sapatilhas->isEmpty())
            <div class="estado-vazio"><h2>Ainda não tem favoritos.</h2><p>Selecione o coração junto de uma sapatilha para a guardar aqui.</p><a class="botao botao-escuro" href="{{ route('sapatilhas.index') }}">Explorar catálogo</a></div>
        @else
            <div class="grelha-produtos">@foreach($sapatilhas as $sapatilha)<x-cartao-sapatilha :sapatilha="$sapatilha" />@endforeach</div>
        @endif
        <div class="paginacao">{{ $sapatilhas->links() }}</div>
    </section>
</x-loja>
