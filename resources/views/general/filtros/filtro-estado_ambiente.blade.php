<div class="form-group">
    <label for="filtro-estado_ambiente"><strong>Estado de uso del ambiente</strong></label>
    <select class="form-control" id="filtro-estado_ambiente" name="estado_ambiente">
        <option value="">Seleccione un estado</option>
        <option value="H" {{ isset($_GET['estado_ambiente']) && $_GET['estado_ambiente'] == 'H' ? 'selected' : '' }}>Habilitado</option>
        <option value="I" {{ isset($_GET['estado_ambiente']) && $_GET['estado_ambiente'] == 'I' ? 'selected' : '' }}>Inhabilitado</option>
    </select>
</div>
