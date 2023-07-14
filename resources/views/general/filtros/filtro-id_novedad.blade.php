<div class="form-group">
    <label for="filtro-id_novedad"><strong>Id novedad</strong></label>
    <select class="form-control" id="filtro-id_novedad" name="id_novedad">
        <option value="">Seleccione un Id de novedad</option>
        @foreach ($documentosList as $item)
            <option value="{{ $item->id_novedad }}"
                {{ isset($_GET['id_novedad']) && $_GET['id_novedad'] == $item->id_novedad ? 'selected' : '' }}>
                {{ $item->id_novedad }}
            </option>
        @endforeach
    </select>
</div>