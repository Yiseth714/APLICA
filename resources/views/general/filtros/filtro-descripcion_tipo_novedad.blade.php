<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descripcion_tipo_novedad" class="form-label" ><strong>Describa el tipo de novedad</strong></label>
    <input type="text" class="form-control form-control-sm" name="descripcion" placeholder="Describa brevemente el tipo de novedad" style="font-family: inherit; font-size: inherit;" value="{{ isset($_GET['descripcion']) ? $_GET['descripcion'] : '' }}">
</div>