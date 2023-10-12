{{-- <div class="form-group">
    <label for="filtro-id_usuario_grupo"><strong>Id usuarios</strong></label>
    <select class="form-control" id="filtro-id_usuario_grupo" name="id_usuario">
        <option value="">Seleccione un id de usuario</option>
        @foreach ($usuariosList as $item)
            <option value="{{ $item->id_usuario }}"
                {{ isset($_GET['id_usuario']) && $_GET['id_usuario'] == $item->id_usuario ? 'selected' : '' }}>
                ( {{ $item->id_usuario }} ) - {{ $item->usuario->nombre }} {{ $item->usuario->apellido }}
            </option>
        @endforeach
    </select>
</div> --}}
<div class="form-group">
    <label for="filtro-id_usuario_grupo" class="form-label">
        <strong>Escriba el documento que desea buscar</strong>
    </label>
    <input type="text" class="form-control form-control-sm" name="id_usuario"
        placeholder="Escriba documento completo o fragmento de el" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '' }}">
</div>