<div class="form-group">
    <label for="filtro-area" ><strong>Area</strong></label>
    <select class="form-control" id="filtro-area" name="nombre">
        <option value="">Seleccione un area</option>
        @foreach ($areasList as $item)
            <option value="{{ $item->nombre }}" {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                 {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>
