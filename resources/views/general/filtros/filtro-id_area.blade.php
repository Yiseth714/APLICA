<div class="form-group">
    <label for="filtro-id_area"><strong>Area</strong></label>
    <select class="form-control" id="filtro-id_area" name="id_area">
        <option value="">Seleccione un area</option>
        @foreach ($areasList as $item)
            <option value="{{ $item->id_area }}"
                {{ isset($_GET['id_area']) && $_GET['id_area'] == $item->id_area ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>
