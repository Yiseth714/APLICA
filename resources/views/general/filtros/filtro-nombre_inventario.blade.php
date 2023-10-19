<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-nombre_inventario" class="form-label"><strong>Ingresa el nombre del elemento</strong></label>
    <input type="text" class="form-control form-control-sm" name="nombre" placeholder="Escriba el nombre del elemento que desea buscar"
        style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['nombre']) ? $_GET['nombre'] : '' }}">
</div>