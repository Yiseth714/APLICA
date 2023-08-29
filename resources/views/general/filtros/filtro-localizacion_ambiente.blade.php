<div class="form-group">
    <label for="filtro-localizacion_ambiente"><strong>Localización del Ambiente</strong></label>
    <select class="form-control" id="filtro-localizacion_ambiente" name="localizacion">
        <option value="">Seleccione un lugar</option>
        @foreach ($localizacionesList as $item)
            <option value="{{ $item->localizacion }}"
                {{ isset($_GET['localizacion']) && $_GET['localizacion'] == $item->localizacion ? 'selected' : '' }}>
                {{ $item->localizacion }}
            </option>
        @endforeach
    </select>
</div>