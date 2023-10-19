<div class="form-group">
    <label for="filtro-nombre_ambiente"><strong>Nombre del ambiente</strong></label>
    <select class="form-control" id="filtro-nombre_ambiente" name="nombre">
        <option value="">Seleccione un ambiente</option>
        @foreach ($ambientesList as $item)
            <option value="{{ $item->nombre }}"
                {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                {{ $item->id_ambiente }} - {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>