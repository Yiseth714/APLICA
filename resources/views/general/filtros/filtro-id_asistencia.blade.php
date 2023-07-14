<div class="form-group">
    <label for="filtro-id_asistencia"><strong>Id asistencia</strong></label>
    <select class="form-control" id="filtro-id_asistencia" name="id_asistencia">
        <option value="">Seleccione un id</option>
        @foreach ($asistenciasList as $item)
            <option value="{{ $item->id_asistencia }}"
                {{ isset($_GET['id_asistencia']) && $_GET['id_asistencia'] == $item->id_asistencia ? 'selected' : '' }}>
                {{ $item->id_asistencia }}
            </option>
        @endforeach
    </select>
</div>