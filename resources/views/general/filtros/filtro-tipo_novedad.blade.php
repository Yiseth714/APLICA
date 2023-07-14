<div class="form-group">
    <label for="filtro-tipo_novedad" ><strong>Tipo novedad</strong></label>
    <select class="form-control" id="filtro-tipo_novedad" name="id_tipo_novedad">
        <option value="">Seleccione un tipo de novedad</option>
        @foreach ($tipoNovedadList as $item)
            <option value="{{ $item->id_tipo_novedad }}" {{ isset($_GET['id_tipo_novedad']) && $_GET['id_tipo_novedad'] == $item->id_tipo_novedad ? 'selected' : '' }}>
                 {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>