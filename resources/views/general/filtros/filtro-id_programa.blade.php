<div class="form-group">
    <label for="filtro-nombre"><strong>Programas</strong></label>
    <select class="form-control" id="filtro-id_programa" name="id_programa">
        <option value="">Seleccione un programa</option>
        @foreach ($programasList as $item)
            <option value="{{ $item->id_programa }}"
                {{ isset($_GET['id_programa']) && $_GET['id_programa'] == $item->id_programa ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>

