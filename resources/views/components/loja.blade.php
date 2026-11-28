@props(['titulo' => null])
<x-pagina :titulo="$titulo" class="loja-page">
    <x-navegacao-loja />
    <main id="conteudo">
        @if(session('sucesso') || session('erro'))
            <div class="content-width alertas-publicos"><x-alertas /></div>
        @endif
        {{ $slot }}
    </main>
    <x-rodape />
</x-pagina>
