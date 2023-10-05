<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-descargos_comite" class="form-label"><strong>Descargos</strong></label>
    <input type="text" class="form-control form-control-sm" name="descargos" placeholder="Describa brevemente los descargos"
        style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['descargos']) ? $_GET['descargos'] : '' }}">
</div>