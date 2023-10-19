<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_ambiente" class="form-label"><strong>Describa el ambiente</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion"
        placeholder="Describa brevemente el ambiente" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descripcion']) ? $_GET['descripcion'] : '' }}">
</div>
