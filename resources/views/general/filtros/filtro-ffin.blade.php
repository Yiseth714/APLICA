<div class="form-group">
    <label for="filtro-ffin" ><strong>Fecha de finalización</strong></label>
    <select class="form-control" id="filtro-ffin" name="ffin">
        <option value="">Seleccione una fecha</option>
        @foreach ($ffinList as $item)
            <option value="{{ $item->ffin }}" {{ isset($_GET['ffin']) && $_GET['ffin'] == $item->ffin ? 'selected' : '' }}>
                 {{ $item->ffin }}
            </option>
        @endforeach
    </select>
</div>