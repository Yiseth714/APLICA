<div class="form-group">
    <label for="filtro-nombre_documento"><strong>Nombre documento</strong></label>
    <select class="form-control" id="filtro-nombre_documento" name="nombre">
        <option value="">Seleccione un documento</option>
        @foreach ($nombreDocumentoList as $item)
            <option value="{{ $item->nombre }}"
                {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>