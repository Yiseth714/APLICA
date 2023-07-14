<div class="form-group">
    <label for="filtro-id_asistencia_novedad"><strong>Id asistencia</strong></label>
    <select class="form-control" id="filtro-id_asistencia_novedad" name="id_asistencia">
        <option value="">Seleccione un Id de asistencia</option>
        @foreach ($asisteciasNovedadesList as $item)
            <option value="{{ $item->id_asistencia }}"
                {{ isset($_GET['id_asistencia']) && $_GET['id_asistencia'] == $item->id_asistencia ? 'selected' : '' }}>
                {{ $item->id_asistencia }}
            </option>
        @endforeach
    </select>
</div>
