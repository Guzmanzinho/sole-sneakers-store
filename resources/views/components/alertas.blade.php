@if (session('sucesso'))
    <p class="alerta alerta-sucesso" role="status">{{ session('sucesso') }}</p>
@endif
@if (session('erro'))
    <p class="alerta alerta-erro" role="alert">{{ session('erro') }}</p>
@endif
