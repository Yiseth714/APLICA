<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-ficha_academica_practica" class="form-label"><strong>Fichas académicas con prácticas</strong></label>
    <input type="text" class="form-control form-control-sm" name="id_ficha_academica"
        placeholder="Ingrese el número de ficha que desea buscar" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '' }}">
</div>
