<div class="form-group">
    <label for="filtro-tipo_ambiente"><strong>Tipo de ambiente</strong></label>
    <select class="form-control" id="filtro-tipo_ambiente" name="tipo_ambiente">
        <option value="">Seleccione un tipo de ambiente</option>
        <option value="E" {{ isset($_GET['tipo_ambiente']) && $_GET['tipo_ambiente'] == 'E' ? 'selected' : '' }}>Externo</option>
        <option value="I" {{ isset($_GET['tipo_ambiente']) && $_GET['tipo_ambiente'] == 'I' ? 'selected' : '' }}>Interno</option>
    </select>
</div>