@props(['nome', 'rotulo'])
<div class="campo">
    <label for="{{ $nome }}">{{ $rotulo }}</label>
    {{ $slot }}
    @error($nome)<span class="erro-campo" id="{{ $nome }}-erro">{{ $message }}</span>@enderror
</div>
