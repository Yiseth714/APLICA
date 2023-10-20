<div class="form-group">
    <label for="filtro-ambiente_asignacion"><strong>Nombre del ambiente</strong></label>
    <select class="form-control" id="filtro-ambiente_asignacion" name="id_ambiente">
        <option value="">Seleccione un ambiente</option>
        @foreach ($ambienteList as $item)
            <option value="{{ $item->id_ambiente }}"
                {{ isset($_GET['id_ambiente']) && $_GET['id_ambiente'] == $item->id_ambiente ? 'selected' : '' }}>
                {{ $item->id_ambiente }} - {{ $item->nombre }}
        @endforeach
    </select>
</div>