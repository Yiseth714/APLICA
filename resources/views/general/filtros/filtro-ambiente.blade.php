<div class="form-group">
    <label for="filtro-ambiente"><strong>Ambientes</strong></label>
    <select class="form-control" id="filtro-ambiente" name="ambiente">
        <option value="">Seleccione un ambiente</option>
        @foreach ($ambientesList as $item)
            <option value="{{ $item->ambiente }}"
                {{ isset($_GET['ambiente']) && $_GET['ambiente'] == $item->ambiente ? 'selected' : '' }}>
                {{ $item->ambiente }}
            </option>
        @endforeach
    </select>
</div>