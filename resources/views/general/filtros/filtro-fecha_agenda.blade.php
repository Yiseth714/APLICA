<div class="form-group">
    <label for="filtro-fecha_agenda" ><strong>Fecha programada</strong></label>
    <select class="form-control" id="filtro-fecha_agenda" name="fecha">
        <option value="">Seleccione una fecha programada</option>
        @foreach ($fechasList as $item)
            <option value="{{ $item->fecha }}" {{ isset($_GET['fecha']) && $_GET['fecha'] == $item->fecha ? 'selected' : '' }}>
                 {{ $item->fecha }}
            </option>
        @endforeach
    </select>
</div>