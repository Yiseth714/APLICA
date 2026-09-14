<div class="form-group">
    <label for="filtro-empresa_detalle_practica"><strong>Empresa asignada</strong></label>
    <select class="form-control" id="filtro-empresa_detalle_practica" name="empresa">
        <option value="">Todas</option>
        <option value="si" {{ isset($_GET['empresa']) && $_GET['empresa'] == 'si' ? 'selected' : '' }}>Con empresa asignada</option>
        <option value="no" {{ isset($_GET['empresa']) && $_GET['empresa'] == 'no' ? 'selected' : '' }}>Sin empresa asignada</option>
    </select>
</div>