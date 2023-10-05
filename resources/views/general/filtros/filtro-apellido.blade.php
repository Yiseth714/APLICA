<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-apellido" class="form-label" ><strong>Apellido</strong></label>
    <input type="text" class="form-control form-control-sm" name="apellido" placeholder="Ingrese el apellido que desea buscar" style="font-family: inherit; font-size: inherit;"  value="{{ isset($_GET['apellido']) ? $_GET['apellido'] : '' }}">
</div>