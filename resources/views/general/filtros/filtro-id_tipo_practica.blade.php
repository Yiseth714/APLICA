<div class="form-group">
    <label for="filtro-id_tipo_practica"><strong>Tipos de práctica</strong></label>
    <select class="form-control" id="filtro-id_tipo_practica" name="id_tipo_practica">
        <option value="">Seleccione un tipo de práctica</option>
        @foreach ($alternativasList as $item)
            <option value="{{ $item->id_tipo_practica }}"
                {{ isset($_GET['id_tipo_practica']) && $_GET['id_tipo_practica'] == $item->id_tipo_practica ? 'selected' : '' }}>
                {{ $item->id_tipo_practica }}
            </option>
        @endforeach
    </select>
</div>