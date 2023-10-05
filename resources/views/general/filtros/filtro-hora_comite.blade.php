<div class="form-group">
    <label for="filtro-hora_comite"><strong>Hora Comité</strong></label>
    <select class="form-control" id="filtro-hora_comite" name="hora">
        <option value="">Seleccione una hora</option>
        @foreach ($horasList as $item)
            <option value="{{ $item->hora }}"
                {{ isset($_GET['hora']) && $_GET['hora'] == $item->hora ? 'selected' : '' }}>
                {{ $item->hora }}
            </option>
        @endforeach
    </select>
</div>