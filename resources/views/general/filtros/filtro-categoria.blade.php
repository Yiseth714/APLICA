<div class="form-group">
    <label for="filtro-categoria"><strong>Categorias</strong></label>
    <select class="form-control" id="filtro-categoria" name="categoria">
        <option value="">Seleccione una categoria</option>
        @foreach ($categoriasNovedadesList as $item)
            <option value="{{ $item->categoria }}"
                {{ isset($_GET['categoria']) && $_GET['categoria'] == $item->categoria ? 'selected' : '' }}>
                {{ $item->categoria }}
            </option>
        @endforeach
    </select>
</div>