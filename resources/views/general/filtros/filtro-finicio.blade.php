{{-- <div class="form-group">
    <label for="filtro-finicio"><strong>Fecha de inicio</strong></label>
    <select class="form-control" id="filtro-finicio" name="finicio">
        <option value="">Seleccione una fecha</option>
        @foreach ($finicioList as $item)
            <option value="{{ $item->finicio }}"
                {{ isset($_GET['finicio']) && $_GET['finicio'] == $item->finicio ? 'selected' : '' }}>
                {{ $item->finicio }}
            </option>
        @endforeach
    </select>
</div> --}}
<div class="form-group">
    <label for="filtro-finicio" class="form-label">
        <strong>Escriba una fecha de inicio</strong>&nbsp;&nbsp;&nbsp;(ejm. 2023-08-16)
    </label>
    <input type="text" class="form-control form-control-sm" name="finicio"
        placeholder="Escriba la fecha que desea buscar" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['finicio']) ? $_GET['finicio'] : '' }}">
</div>
