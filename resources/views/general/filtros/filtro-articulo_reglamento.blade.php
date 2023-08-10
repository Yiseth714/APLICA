<div class="form-group">
    <label for="filtro-articulo_reglamento"><strong>Articulo</strong></label>
    <select class="form-control" id="filtro-articulo_reglamento" name="articulo">
        <option value="">Seleccione un articulo</option>
        @foreach ($articulosList as $item)
            <option value="{{ $item->articulo }}"
                {{ isset($_GET['articulo']) && $_GET['articulo'] == $item->articulo ? 'selected' : '' }}>
                {{ $item->articulo }}
            </option>
        @endforeach
    </select>
</div>