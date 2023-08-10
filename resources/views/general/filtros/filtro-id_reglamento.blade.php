<div class="form-group">
    <label for="filtro-id_reglamento"><strong>Reglamentos</strong></label>
    <select class="form-control" id="filtro-id_reglamento" name="id_reglamento">
        <option value="">Seleccione un ID de reglamento</option>
        @foreach ($reglamentosList as $item)
            <option value="{{ $item->id_reglamento }}"
                {{ isset($_GET['id_reglamento']) && $_GET['id_reglamento'] == $item->id_reglamento ? 'selected' : '' }}>
                {{ $item->id_reglamento }}
            </option>
        @endforeach
    </select>
</div>