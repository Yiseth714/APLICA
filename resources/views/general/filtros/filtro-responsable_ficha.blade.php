<div class="form-group">
  <label for="filtro-responsable_ficha" ><strong>Gestor de la Ficha Académica</strong></label>
  <select class="form-control" id="filtro-responsable_ficha" name="responsable">
      <option value="">Seleccione un usuario</option>
      @foreach ($responsableList as $item)
          <option value="{{ $item->responsable }}" {{ isset($_GET['responsable']) && $_GET['responsable'] == $item->responsable ? 'selected' : '' }}>
               {{ $item->responsable }} - {{ $item->usuario->nombre }} {{ $item->usuario->apellido }}
          </option>
      @endforeach
  </select>
</div>