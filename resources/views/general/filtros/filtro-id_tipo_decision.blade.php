<div class="form-group">
    <label for="filtro-id_tipo_decision"><strong>Id tipo decisión</strong></label>
    <select class="form-control" id="filtro-id_tipo_decision" name="id_tipo_decision">
        <option value="">Seleccione un Id tipo de decisión</option>
        @foreach ($idTipoDecisionesList as $item)
            <option value="{{ $item->id_tipo_decision }}"
                {{ isset($_GET['id_tipo_decision']) && $_GET['id_tipo_decision'] == $item->id_tipo_decision ? 'selected' : '' }}>
                {{ $item->id_tipo_decision }}
            </option>
        @endforeach
    </select>
</div>
