<div class="form-group">
    <label for="filtro-id_motivo_citacion"><strong>Id Motivo Citación</strong></label>
    <select class="form-control" id="filtro-id_motivo_citacion" name="id_motivo_citacion">
        <option value="">Seleccione un Id motivo citación</option>
        @foreach ($idMotivoCitacionList as $item)
            <option value="{{ $item->id_motivo_citacion }}"
                {{ isset($_GET['id_motivo_citacion']) && $_GET['id_motivo_citacion'] == $item->id_motivo_citacion ? 'selected' : '' }}>
                {{ $item->id_motivo_citacion }}
            </option>
        @endforeach
    </select>
</div>