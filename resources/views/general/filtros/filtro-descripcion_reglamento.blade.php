<div class="mb-3">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_reglamento" class="form-label"><strong>Describa el reglamento</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion"
        placeholder="Describa brevemente el reglamento" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descripcion']) ? $_GET['descripcion'] : '' }}">
</div>