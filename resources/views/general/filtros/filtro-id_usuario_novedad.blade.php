<div class="form-group">
    <label for="filtro-id_usuario_novedad"><strong>Usuarios con novedades</strong></label>
    <select class="form-control" id="filtro-id_usuario_novedad" name="id_usuario">
        <option value="">Seleccione un usuario con novedad</option>
        @foreach ($usuariosList as $item)
            <option value="{{ $item->id_usuario }}"
                {{ isset($_GET['id_usuario']) && $_GET['id_usuario'] == $item->id_usuario ? 'selected' : '' }}>
                {{ $item->id_usuario }} - {{ $item->usuarios->nombre }} {{ $item->usuarios->apellido }}
            </option>
        @endforeach
    </select>
</div>