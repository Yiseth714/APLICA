<div class="form-group">
    <label for="filtro-novedad"><strong>Id novedades</strong></label>
    <select class="form-control" id="filtro-novedad" name="id_novedad">
        <option value="">Seleccione un Id de novedad</option>
        @foreach ($novedadesList as $item)
            <option value="{{ $item->id_novedad }}"
                {{ isset($_GET['id_novedad']) && $_GET['id_novedad'] == $item->id_novedad ? 'selected' : '' }}>
                {{ $item->id_novedad }}
            </option>
        @endforeach
    </select>
</div>