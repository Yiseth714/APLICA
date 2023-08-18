<div class="form-group">
    <label for="filtro-id_estado_comite"><strong>Id Estado Comité</strong></label>
    <select class="form-control" id="filtro-id_estado_comite" name="id_estado_comite">
        <option value="">Seleccione un Id de estado comité</option>
        @foreach ($idEstadoList as $item)
            <option value="{{ $item->id_estado_comite }}"
                {{ isset($_GET['id_estado_comite']) && $_GET['id_estado_comite'] == $item->id_estado_comite ? 'selected' : '' }}>
                {{ $item->id_estado_comite }}
            </option>
        @endforeach
    </select>
</div>