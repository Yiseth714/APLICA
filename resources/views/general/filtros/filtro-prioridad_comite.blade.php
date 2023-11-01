<div class="form-group">
    <label for="filtro-prioridad_solicitud"><strong>Prioridad de la solictud</strong></label>
    <select class="form-control" id="filtro-prioridad_solicitud" name="prioridad">
        <option value="">Seleccione motivo solicitud</option>
        <option value="A" {{ isset($_GET['prioridad']) && $_GET['prioridad'] == 'A' ? 'selected' : '' }}>Alta</option>
        <option value="B" {{ isset($_GET['prioridad']) && $_GET['prioridad'] == 'B' ? 'selected' : '' }}>Baja</option>
    </select>
</div>