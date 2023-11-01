<div class="form-group">
    <label for="filtro-categoria_novedad"><strong>Categorías de la novedad</strong></label>
    <select class="form-control" id="filtro-categoria_novedad" name="categoria">
        <option value="">Seleccione una categoría por la que desea buscar</option>
        <option value="E" {{ isset($_GET['categoria']) && $_GET['categoria'] == 'E' ? 'selected' : '' }}>E (Excusa)</option>    
        <option value="F" {{ isset($_GET['categoria']) && $_GET['categoria'] == 'F' ? 'selected' : '' }}>F (Falta)</option>
        <option value="R" {{ isset($_GET['categoria']) && $_GET['categoria'] == 'R' ? 'selected' : '' }}>R (Retraso)</option>
        <option value="O" {{ isset($_GET['categoria']) && $_GET['categoria'] == 'O' ? 'selected' : '' }}>O (Observación)</option>
    </select>
</div>