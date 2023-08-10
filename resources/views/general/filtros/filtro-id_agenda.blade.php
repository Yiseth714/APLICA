<div class="form-group">
    <label for="filtro-id_agenda"><strong>Agendas</strong></label>
    <select class="form-control" id="filtro-id_agenda" name="id_agenda">
        <option value="">Seleccione un ID de Agenda</option>
        @foreach ($agendasList as $item)
            <option value="{{ $item->id_agenda }}"
                {{ isset($_GET['id_agenda']) && $_GET['id_agenda'] == $item->id_agenda ? 'selected' : '' }}>
                {{ $item->id_agenda }}
            </option>
        @endforeach
    </select>
</div>