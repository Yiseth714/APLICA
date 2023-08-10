<div class="form-group">
    <label for="filtro-id_comite"><strong>Comites</strong></label>
    <select class="form-control" id="filtro-id_comite" name="id_comite">
        <option value="">Seleccione un ID de Comite</option>
        @foreach ($comitesList as $item)
            <option value="{{ $item->id_comite }}"
                {{ isset($_GET['id_comite']) && $_GET['id_comite'] == $item->id_comite ? 'selected' : '' }}>
                {{ $item->id_comite }}
            </option>
        @endforeach
    </select>
</div>