<div class="form-group">
    <label for="filtro-id_comite"><strong>Comités</strong></label>
    <select class="form-control" id="filtro-id_comite" name="id_comite">
        <option value="">Seleccione un ID de Comité</option>
        @foreach ($comitesList as $item)
            @if ($item->status_at === 'A')
                <option value="{{ $item->id_comite }}"
                    {{ isset($_GET['id_comite']) && $_GET['id_comite'] == $item->id_comite ? 'selected' : '' }}>
                    {{ $item->id_comite }}
                </option>
            @endif
        @endforeach
    </select>
</div>
