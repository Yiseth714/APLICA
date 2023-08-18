<div class="form-group">
    <label for="filtro-apelacion"><strong>Apelación</strong></label>
    <select class="form-control" id="filtro-apelacion" name="apelacion">
        <option value="">Seleccione una Apelación</option>
        @foreach ($apelacionList as $item)
            <option value="{{ $item->apelacion }}"
                {{ isset($_GET['apelacion']) && $_GET['apelacion'] == $item->apelacion ? 'selected' : '' }}>
                {{ $item->apelacion }}
            </option>
        @endforeach
    </select>
</div>