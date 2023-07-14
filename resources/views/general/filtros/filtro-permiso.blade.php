<div class="form-group">
    <label for="filtro-permiso"><strong>Permisos</strong></label>
    <select class="form-control" id="filtro-permiso" name="permiso">
        <option value="">Seleccione un permiso</option>
        @foreach ($permisosList as $item)
            <option value="{{ $item->nombre }}" {{ isset($_GET['permiso']) && $_GET['permiso'] == $item->nombre ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>
