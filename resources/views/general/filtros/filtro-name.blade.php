<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-name" class="form-label" ><strong>Nombre y Apellido de la persona</strong></label>
    <input type="text" class="form-control form-control-sm" name="name" placeholder="Ingrese el nombre que desea buscar" style="font-family: inherit; font-size: inherit;"  value="{{ isset($_GET['name']) ? $_GET['name'] : '' }}">
    
</div>