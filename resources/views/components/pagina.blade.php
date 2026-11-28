@props(['titulo' => null])
<!doctype html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $titulo ? $titulo.' | SOLE' : 'SOLE | Mais do que sapatilhas' }}</title>
    <link rel="icon" href="{{ asset('sole.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes }}>
    <a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>
    {{ $slot }}
</body>
</html>
