<div class="form-group">
    <!-- Estos son los campos del modal -->
    <label for="filtro-id_usuario" class="form-label" ><strong>Documento de identidad</strong></label>
    <input type="text" class="form-control form-control-sm" name="id_usuario" placeholder="Ingrese el documento que desea buscar" style="font-family: inherit; font-size: inherit;"  value="{{ isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '' }}"> 
</div>