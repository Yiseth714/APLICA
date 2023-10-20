<div class="form-group">
    <label for="filtro-solicitante_ambiente"><strong>Solicitante del Ambiente</strong></label>
    <select class="form-control" id="filtro-solicitante_ambiente" name="solicitante">
        <option value="">Seleccione un solicitante</option>
        @foreach ($solicitanteList as $item)
            <option value="{{ $item->solicitante }}"
                {{ isset($_GET['solicitante']) && $_GET['solicitante'] == $item->solicitante ? 'selected' : '' }}>
                {{ $item->solicitante }} - {{ $item->solicitanteUsuario->nombre }} {{ $item->solicitanteUsuario->apellido }}
            </option>
        @endforeach
    </select>
</div>