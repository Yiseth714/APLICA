<div class="form-group">
    <label for="filtro-usermod_at" ><strong>Usuario que modificó</strong></label>
    <select class="form-control" id="filtro-usermod_at" name="usermod_at">
        <option value="">Seleccione un usuario</option>
        @foreach ($userModAtList as $item)
            <option value="{{ $item->id_usuario }}" {{ isset($_GET['usermod_at']) && $_GET['usermod_at'] == $item->id_usuario ? 'selected' : '' }}>
                ( {{ $item->id_usuario }} )
                - {{ $item->nombre }} {{ $item->apellido }}
            </option>
        @endforeach
    </select>
</div>
