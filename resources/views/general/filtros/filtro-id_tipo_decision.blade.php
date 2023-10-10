<div class="form-group">
    <label for="filtro-id_tipo_decision"><strong>Decisión del Comité</strong></label>
    <select class="form-control" id="filtro-id_tipo_decision" name="id_tipo_decision">
        <option value="">Seleccione una decisión de comité</option>
        @foreach ($idTipoDecisionesList as $item)
            <option value="{{ $item->id_tipo_decision }}"
                {{ isset($_GET['id_tipo_decision']) && $_GET['id_tipo_decision'] == $item->id_tipo_decision ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>
