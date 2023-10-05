<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_ficha_academica" class="form-label"><strong>Describa la Ficha Académica</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion" placeholder="Describa brevemente la ficha académica"
        style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descripcion']) ? $_GET['descripcion'] : '' }}">
</div>