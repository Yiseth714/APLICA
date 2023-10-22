<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-id_numero_placa_inventario" class="form-label"><strong>Ingresa el número de placa</strong></label>
    <input type="text" class="form-control form-control-sm" name="id_numero_placa" placeholder="Escriba el ID que desea buscar"
        style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['id_numero_placa']) ? $_GET['id_numero_placa'] : '' }}">
</div>