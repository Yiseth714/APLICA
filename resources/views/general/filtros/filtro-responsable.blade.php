<div class="form-group">
  <label for="filtro-responsable" ><strong>Responsable de la ficha</strong></label>
  <select class="form-control" id="filtro-responsable" name="id_responsable">
      <option value="">Seleccione un Usuarios</option>
      @foreach ($responsableList as $item)
          <option value="{{ $item->responsable }}" {{ isset($_GET['responsable']) && $_GET['responsable'] == $item->responsable ? 'selected' : '' }}>
               {{ $item->responsable }}
          </option>
      @endforeach
  </select>
</div>