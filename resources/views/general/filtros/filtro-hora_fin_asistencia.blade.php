<div class="form-group">
    <label for="filtro-hora_fin_asistencia"><strong>Hora finalización</strong></label>
    <select class="form-control" id="filtro-hora_fin_asistencia" name="hfin">
        <option value="">Seleccione una hora</option>
        @foreach ($horaFinList as $item)
            <option value="{{ $item->hfin }}"
                {{ isset($_GET['hfin']) && $_GET['hfin'] == $item->hfin ? 'selected' : '' }}>
                {{ $item->hfin }}
            </option>
        @endforeach
    </select>
</div>