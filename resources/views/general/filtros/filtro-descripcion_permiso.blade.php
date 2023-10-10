<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_permiso" class="form-label"><strong>Describa el Permiso</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion_permiso"
        placeholder="Describa brevemente el permiso" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descripcion_permiso']) ? $_GET['descripcion_permiso'] : '' }}">
</div>
