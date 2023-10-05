<div class="form-group">
    <label for="filtro-falta-comite"><strong>Motivo solicitud</strong></label>
    <select class="form-control" id="filtro-falta-comite" name="es_falta">
        <option value="">Seleccione motivo solicitud</option>
        <option value="S" {{ isset($_GET['es_falta']) && $_GET['es_falta'] == 'S' ? 'selected' : '' }}>Si es falta</option>
        <option value="N" {{ isset($_GET['es_falta']) && $_GET['es_falta'] == 'N' ? 'selected' : '' }}>No, es reconocimiento</option>
    </select>
</div>

