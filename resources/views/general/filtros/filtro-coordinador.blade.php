<div class="form-group">
    <label for="filtro-coordinador"><strong>Coordinadores</strong></label>
    <select class="form-control" id="filtro-coordinador" name="coordinador">
        <option value="">Seleccione un coordinador</option>
        @foreach ($coordinadoresList as $item)
            <option value="{{ $item->coordinador }}"
                {{ isset($_GET['coordinador']) && $_GET['coordinador'] == $item->coordinador ? 'selected' : '' }}>
                {{ $item->coordinador }} - {{ $item->nombre_completo }}
            </option>
        @endforeach
    </select>
</div>

