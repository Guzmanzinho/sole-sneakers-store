<x-campo nome="imagem" rotulo="Imagem">
    <input id="imagem" name="imagem" type="file" accept=".jpg,.jpeg,.png,.webp" data-preview="previsualizacao" aria-describedby="imagem-ajuda{{ $errors->has('imagem') ? ' imagem-erro' : '' }}" @required(!$modelo->exists)>
    <small id="imagem-ajuda">JPEG, PNG ou WebP. Máximo de 5 MB e 5000 × 5000 píxeis.</small>
    <img id="previsualizacao" @if($modelo->exists) src="{{ $modelo->imagem_url }}" @else hidden @endif class="imagem-previa" width="180" height="135" alt="Pré-visualização da imagem">
</x-campo>
