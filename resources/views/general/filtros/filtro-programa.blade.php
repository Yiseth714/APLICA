<div class="form-group">
    <label for="filtro-programa" ><strong>Programas</strong></label>
      <select class="form-control" id="filtro-programa" name="nombre">
        <option value="">Seleccione un programa</option>
        @foreach ($programasList as $item)
            <option value="{{ $item->nombre }}" {{ isset($_GET['nombre']) && $_GET['nombre'] == $item->nombre ? 'selected' : '' }}>
                 {{ $item->nombre }}
            </option>
        @endforeach
    </select>
</div>

