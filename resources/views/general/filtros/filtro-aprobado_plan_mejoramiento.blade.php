<div class="form-group">
    <label for="filtro-aprobado_plan_mejoramiento"><strong>Estado del plan de mejoramiento</strong></label>
    <select class="form-control" id="filtro-aprobado_plan_mejoramiento" name="aprobado">
        <option value="">Seleccione un estado</option>
        <option value="S" {{ isset($_GET['aprobado']) && $_GET['aprobado'] == 'S' ? 'selected' : '' }}>Aprobado</option>
        <option value="N" {{ isset($_GET['aprobado']) && $_GET['aprobado'] == 'N' ? 'selected' : '' }}>Aún no ha sido aprobado</option>
    </select>
</div>
