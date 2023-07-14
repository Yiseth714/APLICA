<div class="form-group">
    <label for="filtro-justificacion_novedad"><strong>Justificaciones</strong></label>
    <select class="form-control" id="filtro-justificacion_novedad" name="justificacion">
        <option value="">Seleccione uuna justificación</option>
        @foreach ($novedadesList as $item)
            <option value="{{ $item->justificacion }}"
                {{ isset($_GET['justificacion']) && $_GET['justificacion'] == $item->justificacion ? 'selected' : '' }}>
                {{ $item->justificacion }}
            </option>
        @endforeach
    </select>
</div>