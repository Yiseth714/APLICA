<div class="form-group">
    <label for="filtro-categoria_inventario"><strong>Inventario por Categoría</strong></label>
    <select class="form-control" id="filtro-categoria_inventario" name="id_categoria">
        <option value="">Seleccione una categoría</option>
        @foreach ($categoriasList as $item)
            <option value="{{ $item->id_categoria }}"
                {{ isset($_GET['id_categoria']) && $_GET['id_categoria'] == $item->id_categoria ? 'selected' : '' }}>
                {{ $item->id_categoria }} - {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>