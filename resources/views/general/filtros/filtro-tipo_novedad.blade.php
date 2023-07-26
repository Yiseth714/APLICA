<div class="form-group">
    <label for="filtro-tipo_novedad" ><strong>Tipo novedad</strong></label>
    <select class="form-control" id="filtro-tipo_novedad" name="nombre">
        <option value="">Seleccione un tipo de novedad</option>
        @foreach ($tipoNovedadList as $item)
            <option value="{{ $item->nombre }}" {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                 {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>