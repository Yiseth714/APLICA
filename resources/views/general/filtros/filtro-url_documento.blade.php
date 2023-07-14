<div class="form-group">
    <label for="filtro-url_documento"><strong>Url documento</strong></label>
    <select class="form-control" id="filtro-url_documento" name="url">
        <option value="">Seleccione una Url</option>
        @foreach ($documentosList as $item)
            <option value="{{ $item->url }}"
                {{ isset($_GET['url']) && $_GET['url'] == $item->url ? 'selected' : '' }}>
                {{ $item->url }}
            </option>
        @endforeach
    </select>
</div>