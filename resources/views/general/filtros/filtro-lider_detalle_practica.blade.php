<div class="form-group">
    <label for="filtro-lider_detalle_practica" class="form-label">
        <strong>Lider de seguimiento</strong>
    </label>
    <input type="text" class="form-control form-control-sm" name="lider"
        placeholder="Escriba documento completo o fragmento de el" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['lider']) ? $_GET['lider'] : '' }}">
</div>