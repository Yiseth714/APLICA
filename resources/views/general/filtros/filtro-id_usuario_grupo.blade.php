<div class="form-group">
    <label for="filtro-id_usuario_grupo" class="form-label">
        <strong>Aprendiz</strong>
    </label>
    <input type="text" class="form-control form-control-sm" name="id_usuario"
        placeholder="Escriba documento completo o fragmento de el" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '' }}">
</div>