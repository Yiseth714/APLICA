<div class="form-group">
    <label for="filtro-prioridad_solicitud"><strong>Prioridad de la solictud</strong></label>
    <select class="form-control" id="filtro-prioridad_solicitud" name="prioridad">
        <option value="">Seleccione motivo solicitud</option>
        <option value="U" {{ isset($_GET['prioridad']) && $_GET['prioridad'] == 'U' ? 'selected' : '' }}>Urgente</option>
        <option value="M" {{ isset($_GET['prioridad']) && $_GET['prioridad'] == 'M' ? 'selected' : '' }}>Mediana</option>
    </select>
</div>