@props(['src', 'alt', 'largura' => 640, 'prioritaria' => false])
@php
    $url = parse_url($src, PHP_URL_HOST) === 'res.cloudinary.com'
        ? str_replace('/image/upload/', '/image/upload/f_auto,q_auto,w_'.$largura.'/', $src)
        : $src;
@endphp
<img src="{{ $url }}" alt="{{ $alt }}" width="{{ $largura }}" height="{{ $largura }}"
    loading="{{ $prioritaria ? 'eager' : 'lazy' }}" @if($prioritaria) fetchpriority="high" @endif
    decoding="async" {{ $attributes }}>
