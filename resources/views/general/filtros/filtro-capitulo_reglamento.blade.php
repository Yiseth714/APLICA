<div class="form-group">
    <label for="filtro-capitulo_reglamento"><strong>Capitulo</strong></label>
    <select class="form-control" id="filtro-capitulo_reglamento" name="capitulo">
        <option value="">Seleccione un capitulo</option>
        @foreach ($capitulosList as $item)
            <option value="{{ $item->capitulo }}"
                {{ isset($_GET['capitulo']) && $_GET['capitulo'] == $item->capitulo ? 'selected' : '' }}>
                {{ $item->capitulo }}
            </option>
        @endforeach
    </select>
</div>