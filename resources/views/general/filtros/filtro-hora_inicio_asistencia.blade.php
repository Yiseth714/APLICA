<div class="form-group">
    <label for="filtro-hora_inicio_asistencia"><strong>Hora inicio</strong></label>
    <select class="form-control" id="filtro-hora_inicio_asistencia" name="hinicio">
        <option value="">Seleccione una hora</option>
        @foreach ($horaInicioList as $item)
            <option value="{{ $item->hinicio }}"
                {{ isset($_GET['hinicio']) && $_GET['hinicio'] == $item->hinicio ? 'selected' : '' }}>
                {{ $item->hinicio }}
            </option>
        @endforeach
    </select>
</div>