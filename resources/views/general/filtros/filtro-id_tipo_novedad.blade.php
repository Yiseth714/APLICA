<div class="form-group">
    <label for="filtro-id_tipo_novedad" ><strong>Id tipo novedad</strong></label>
    <select class="form-control" id="filtro-id_tipo_novedad" name="id_tipo_novedade">
        <option value="">Seleccione un id de tipo de novedad</option>
        @foreach ($tipoNovedadList as $item)
            <option value="{{ $item->id_tipo_novedad }}" 
                {{ isset($_GET['id_tipo_novedade']) && $_GET['id_tipo_novedade'] == $item->id_tipo_novedad ? 'selected' : '' }}>
                {{ $item->id_tipo_novedad }}
            </option>
        @endforeach
    </select>
</div>