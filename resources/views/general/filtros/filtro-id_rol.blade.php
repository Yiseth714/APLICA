<div class="form-group">
    <label for="filtro-id_rol" ><strong>Id roles</strong></label>
    <select class="form-control" id="filtro-id_rol" name="id_rol">
        <option value="">Seleccione un id</option>
        @foreach ($rolesList as $item)
            <option value="{{ $item->id_rol }}" {{ isset($_GET['id_rol']) && $_GET['id_rol'] == $item->id_rol ? 'selected' : '' }}>
                {{ $item->id_rol }}
            </option>
        @endforeach
    </select>
</div>