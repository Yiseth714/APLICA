{{-- <div class="form-group">
    <label for="filtro-ffin" ><strong>Fecha de finalización</strong></label>
    <select class="form-control" id="filtro-ffin" name="ffin">
        <option value="">Seleccione una fecha</option>
        @foreach ($ffinList as $item)
            <option value="{{ $item->ffin }}" {{ isset($_GET['ffin']) && $_GET['ffin'] == $item->ffin ? 'selected' : '' }}>
                 {{ $item->ffin }}
            </option>
        @endforeach
    </select>
</div> --}}
<div class="form-group">
    <label for="filtro-ffin" class="form-label">
        <strong>Escriba una fecha de finalización</strong>&nbsp;&nbsp;&nbsp;(ejm. 2023-08-16)
    </label>
    <input type="text" class="form-control form-control-sm" name="ffin"
        placeholder="Escriba la fecha que desea buscar" style="font-family: inherit; font-size: inherit;"
        value="{{ isset($_GET['ffin']) ? $_GET['ffin'] : '' }}">
</div>