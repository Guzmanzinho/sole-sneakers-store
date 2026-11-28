<x-loja titulo="Marcas">
    <section class="content-width secao pagina-inicio">
        <div class="cabecalho-pagina"><h1>Marcas<span>.</span></h1><p>Uma seleção de estilos, da corrida ao skate e à rua.</p></div>
        @if($marcas->isEmpty())<p class="estado-vazio">Ainda não há marcas no catálogo.</p>@endif
        <div class="grelha-marcas">@foreach($marcas as $marca)<x-cartao-marca :marca="$marca" />@endforeach</div>
        <div class="paginacao">{{ $marcas->links() }}</div>
    </section>
    <x-destaque :sapatilha="$destaque" />
</x-loja>
