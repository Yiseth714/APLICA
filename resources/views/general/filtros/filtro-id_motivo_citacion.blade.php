<div class="form-group">
    <label for="filtro-id_motivo_citacion"><strong>Instructor Solicitante</strong></label>
    <select class="form-control" id="filtro-id_motivo_citacion" name="id_motivo_citacion">
        <option value="">Seleccione un Instructor Solicitante</option>
        @foreach ($idMotivoCitacionList as $idMotivoCitacion => $idMotivoCitacionSolicitante)
            <option value="{{ $idMotivoCitacion }}"
                {{ isset($_GET['id_motivo_citacion']) && $_GET['id_motivo_citacion'] == $idMotivoCitacion ? 'selected' : '' }}>
                {{ $idMotivoCitacionSolicitante }}
            </option>
        @endforeach
    </select>
</div>
