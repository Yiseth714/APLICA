<div class="form-group">
    <label for="filtro-id_rol" ><strong>Roles</strong></label>
    <select class="form-control" id="filtro-id_rol" name="id_rol">
        <option value="">Seleccione un rol</option>
        @foreach ($rolesList as $item)
            <option value="{{ $item->id_rol }}" {{ isset($_GET['id_rol']) && $_GET['id_rol'] == $item->id_rol ? 'selected' : '' }}>
                 {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>

