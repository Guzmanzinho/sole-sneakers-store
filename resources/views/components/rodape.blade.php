<footer class="site-footer">
    <div class="content-width rodape-grelha">
        <div><a href="{{ route('inicio') }}" class="wordmark" aria-label="SOLE, início">SOLE<span>.</span></a><p>Mais do que sapatilhas.</p></div>
        <nav aria-label="Navegação no rodapé">
            <a href="{{ route('sapatilhas.index') }}">Sapatilhas</a>
            <a href="{{ route('marcas.index') }}">Marcas</a>
            <a href="{{ route('contactos') }}">Contactos</a>
        </nav>
        <div><p>Aplicações Centradas em Redes</p><p>CTeSP em Tecnologias e Programação de Sistemas de Informação</p></div>
    </div>
    <div class="content-width rodape-fundo"><span>© {{ now()->year }} SOLE</span><span>Madeira, Portugal</span></div>
</footer>
