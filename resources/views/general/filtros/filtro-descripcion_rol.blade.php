<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_rol" class="form-label" ><strong>Describa el rol</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion_rol" placeholder="Describa brevemente el rol" style="font-family: inherit; font-size: inherit;" value="{{ isset($_GET['descripcion_rol']) ? $_GET['descripcion_rol'] : '' }}">
</div>
