<div class="form-group">
    <label for="filtro-finicio" ><strong>Fecha de inicio</strong></label>
    <select class="form-control" id="filtro-finicio" name="finicio">
        <option value="">Seleccione una fecha</option>
        @foreach ($finicioList as $item)
            <option value="{{ $item->finicio }}" {{ isset($_GET['finicio']) && $_GET['finicio'] == $item->finicio ? 'selected' : '' }}>
                 {{ $item->finicio }}
            </option>
        @endforeach
    </select>
</div>