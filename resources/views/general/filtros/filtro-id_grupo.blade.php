<div class="form-group">
    <label for="filtro-id_grupo"><strong>Id grupos</strong></label>
    <select class="form-control" id="filtro-id_grupo" name="id_grupo">
        <option value="">Seleccione un programa</option>
        @foreach ($gruposList as $item)
            <option value="{{ $item->id_grupo }}"
                {{ isset($_GET['id_grupo']) && $_GET['id_grupo'] == $item->id_grupo ? 'selected' : '' }}>
                {{ $item->id_grupo }}
            </option>
        @endforeach
    </select>
</div>