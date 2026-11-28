<x-admin-layout titulo="Administração">
    <div class="admin-cabecalho">
        <div><p class="sobretitulo">Gestão da loja</p><h1>Visão geral</h1></div>
        <a class="botao botao-escuro" href="{{ route('admin.sapatilhas.create') }}">Nova sapatilha</a>
    </div>
    <dl class="admin-totais">
        @foreach($totais as $rotulo => $total)
            <div><dt>{{ $rotulo }}</dt><dd>{{ $total }}</dd></div>
        @endforeach
    </dl>
    <section class="admin-painel">
        <div class="admin-cabecalho"><h2>Últimas sapatilhas</h2><a href="{{ route('admin.marcas.create') }}">Criar marca</a></div>
        @forelse($sapatilhas as $sapatilha)
            <div class="linha-recente"><a href="{{ route('admin.sapatilhas.show', $sapatilha) }}">{{ $sapatilha->nome }}</a><span>{{ $sapatilha->marca->nome }} · {{ $sapatilha->precoFormatado() }}</span></div>
        @empty
            <p>Ainda não há sapatilhas no catálogo.</p>
        @endforelse
    </section>
</x-admin-layout>
