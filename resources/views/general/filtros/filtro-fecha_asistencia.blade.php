{{-- <div class="form-group">
    <label for="filtro-fecha_asistencia"><strong>Fecha asistecia</strong></label>
    <select class="form-control" id="filtro-fecha_asistencia" name="fecha">
        <option value="">Seleccione una fecha</option>
        @foreach ($fechasList as $item)
            <option value="{{ $item->fecha }}"
                {{ isset($_GET['fecha']) && $_GET['fecha'] == $item->fecha ? 'selected' : '' }}>
                {{ $item->fecha }}
            </option>
        @endforeach
    </select>
</div> --}}
<div class="form-group">
    <label for="filtro-fecha_asistencia" class="form-label">
        <strong>Escriba una fecha de asistencia</strong>&nbsp;&nbsp;&nbsp;(ejm. 2023-08-16)
    </label>
    <input type="text" class="form-control form-control-sm" name="fecha"
        placeholder="Escriba la fecha que desea buscar" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['fecha']) ? $_GET['fecha'] : '' }}">
</div>