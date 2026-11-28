<x-loja titulo="Contactos">
    <section class="content-width secao pagina-inicio">
        <div class="cabecalho-pagina"><h1>Contactos<span>.</span></h1><p>Informações sobre a SOLE e o catálogo.</p></div>
        <div class="contactos-grelha">
            <div class="contactos-info">
                <h2>SOLE Sneakers Store</h2>
                <p>Projeto académico de Aplicações Centradas em Redes, na Universidade da Madeira.</p>
                <dl class="ficha">
                    <div><dt>Localização</dt><dd>Funchal, Madeira</dd></div>
                    <div><dt>Email</dt><dd>{{ config('sole.contacto_visivel') }}</dd></div>
                    <div><dt>Horário</dt><dd>Segunda a sexta, 10:00–18:00</dd></div>
                </dl>
                @if(config('sole.demo'))<p class="texto-secundario">Localização, email e horário de demonstração.</p>@endif
            </div>
            @if(\App\Services\CorreioLoja::disponivel() && filter_var(config('sole.contacto_email'), FILTER_VALIDATE_EMAIL))
                <form action="{{ route('contactos.enviar') }}" method="POST" class="contactos-form formulario">
                    @csrf <h2>Enviar uma mensagem</h2>
                    <x-campo nome="nome" rotulo="Nome"><input id="nome" name="nome" value="{{ old('nome') }}" required minlength="2" maxlength="120" autocomplete="name"></x-campo>
                    <x-campo nome="email" rotulo="Email"><input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="254" autocomplete="email"></x-campo>
                    <x-campo nome="mensagem" rotulo="Mensagem"><textarea id="mensagem" name="mensagem" rows="6" required minlength="10" maxlength="3000">{{ old('mensagem') }}</textarea></x-campo>
                    @if(config('mail.default') === 'log')<p class="texto-secundario">Modo de demonstração. A mensagem é registada localmente.</p>@endif
                    <button type="submit" class="botao botao-escuro">Enviar mensagem</button>
                </form>
            @endif
        </div>
    </section>
</x-loja>
