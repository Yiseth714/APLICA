<div class="form-group">
    <label for="filtro-id_usuario_novedad"><strong>Id usuarios</strong></label>
    <select class="form-control" id="filtro-id_usuario_novedad" name="id_usuario">
        <option value="">Seleccione un id de usuario</option>
        @foreach ($usuariosList as $item)
            <option value="{{ $item->id_usuario }}"
                {{ isset($_GET['id_usuario']) && $_GET['id_usuario'] == $item->id_usuario ? 'selected' : '' }}>
                {{ $item->id_usuario }}
            </option>
        @endforeach
    </select>
</div>