<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_inventario" class="form-label"><strong>Describa el nombre del elemento</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion" placeholder="Describa brevemente el descripcion del elemento que desea buscar"
        style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descripcion']) ? $_GET['descripcion'] : '' }}">
</div>