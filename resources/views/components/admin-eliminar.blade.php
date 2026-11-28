@props(['acao', 'entidade'])
<details class="confirmar">
    <summary class="botao botao-perigo">Eliminar {{ $entidade }}</summary>
    <form method="POST" action="{{ $acao }}">
        @csrf @method('DELETE')
        <p>Confirma a eliminação deste registo?</p>
        <button class="botao botao-perigo" type="submit">Confirmar eliminação</button>
    </form>
</details>
