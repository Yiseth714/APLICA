<div class="form-group">
    <label for="filtro-id_usuario_grupo"><strong>Id usuarios</strong></label>
    <select class="form-control" id="filtro-id_usuario_grupo" name="id_usuario">
        <option value="">Seleccione un id de usuario</option>
        @foreach ($gruposList as $item)
            <option value="{{ $item->id_usuario }}"
                {{ isset($_GET['id_usuario']) && $_GET['id_usuario'] == $item->id_usuario ? 'selected' : '' }}>
                ( {{ $item->id_usuario }} ) - {{ $item->usuario->nombre }} {{ $item->usuario->apellido }}
            </option>
        @endforeach
    </select>
</div>