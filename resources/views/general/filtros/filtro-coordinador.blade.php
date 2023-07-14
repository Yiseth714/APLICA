<div class="form-group">
    <label for="filtro-coordinador"><strong>Coordinadores</strong></label>
    <select class="form-control" id="filtro-coordinador" name="coordinador">
        <option value="">Seleccione un coordinador</option>
        @foreach ($coordinadores as $item)
            <option value="{{ $item->id_usuario }}"
                {{ isset($_GET['coordinador']) && $_GET['coordinador'] == $item->id_usuario ? 'selected' : '' }}>
                ( {{ $item->id_usuario }} ) {{ $item->nombre }}
                {{ $item->apellido }}
            </option>
        @endforeach
    </select>
</div>
