<div class="form-group">
    <label for="filtro-id_asistencia_novedad"><strong>Asistencia para el día</strong></label>
    <select class="form-control" id="filtro-id_asistencia_novedad" name="id_asistencia">
        <option value="">Seleccione la asistencia que desea buscar</option>
        @foreach ($asisteciasNovedadesList as $item)
            <option value="{{ $item->id_asistencia }}"
                {{ isset($_GET['id_asistencia']) && $_GET['id_asistencia'] == $item->id_asistencia ? 'selected' : '' }}>
                {{ $item->id_asistencia }} - {{ $item->asistencia->fecha }}
            </option>
        @endforeach
    </select>
</div>