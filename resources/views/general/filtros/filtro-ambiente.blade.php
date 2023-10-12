<div class="form-group">
    <label for="filtro-ambiente"><strong>Ambientes</strong></label>
    <select class="form-control" id="filtro-ambiente" name="id_ambiente">
        <option value="">Seleccione un ambiente</option>
        @foreach ($ambientesList as $item)
            <option value="{{ $item->id_ambiente }}"
                {{ isset($_GET['id_ambiente']) && $_GET['id_ambiente'] == $item->id_ambiente ? 'selected' : '' }}>
                {{ $item->id_ambiente }} - {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>