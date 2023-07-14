<div class="form-group">
    <label for="filtro-id_permiso" ><strong>Id Permisos</strong></label>
    <select class="form-control" id="filtro-id_permiso" name="id_permiso">
        <option value="">Seleccione un id</option>
        @foreach ($permisosList as $item)
            <option value="{{ $item->id_permiso }}" {{ isset($_GET['id_permiso']) && $_GET['id_permiso'] == $item->id_permiso ? 'selected' : '' }}>
                 {{ $item->id_permiso }} 
            </option>
        @endforeach
    </select>
</div>