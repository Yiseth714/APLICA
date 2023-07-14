<div class="form-group">
    <label for="filtro-id_documento"><strong>Documentos</strong></label>
    <select class="form-control" id="filtro-id_documento" name="id_documento">
        <option value="">Seleccione un documento</option>
        @foreach ($documentosList as $item)
            <option value="{{ $item->id_documento }}"
                {{ isset($_GET['id_documento']) && $_GET['id_documento'] == $item->id_documento ? 'selected' : '' }}>
                {{ $item->id_documento }}
            </option>
        @endforeach
    </select>
</div>