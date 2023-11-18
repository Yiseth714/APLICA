<div class="form-group">
    <label for="filtro-fecha_plan_mejoramiento"><strong>Fechas de entrega</strong></label>
    <select class="form-control" id="filtro-fecha_plan_mejoramiento" name="fecha_entrega">
        <option value="">Seleccione una fecha de entrega</option>
        @foreach ($fechasList as $item)
            <option value="{{ $item->fecha_entrega }}"
                {{ isset($_GET['fecha_entrega']) && $_GET['fecha_entrega'] == $item->fecha_entrega ? 'selected' : '' }}>
                {{ $item->fecha_entrega }}
            </option>
        @endforeach
    </select>
</div>
