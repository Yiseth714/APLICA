<div class="form-group">
    <label for="filtro-categoria"><strong>Categorías</strong></label>
    <select class="form-control" id="filtro-categoria" name="nombre">
        <option value="">Seleccione una categoría</option>
        @foreach ($categoriasList as $item)
            <option value="{{ $item->nombre }}"
                {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>