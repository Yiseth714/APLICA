<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-nombre" class="form-label" ><strong>Nombre</strong></label>
    <input type="text" class="form-control form-control-sm" name="nombre" placeholder="Ingrese el nombre que desea buscar" style="font-family: inherit; font-size: inherit;"  value="{{ isset($_GET['nombre']) ? $_GET['nombre'] : '' }}">
    
</div>