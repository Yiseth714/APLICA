<div class="form-group">
    <label for="filtro-finicio"><strong>Fecha de inicio</strong></label>
    <select class="form-control" id="filtro-finicio" name="finicio">
        <option value="">Seleccione una fecha</option>
        @foreach ($finicioList as $fechaInicio)
            <option value="{{ $fechaInicio }}"
                {{ isset($_GET['finicio']) && $_GET['finicio'] == $fechaInicio ? 'selected' : '' }}>
                {{ $fechaInicio }}
            </option>
        @endforeach
    </select>
</div>
