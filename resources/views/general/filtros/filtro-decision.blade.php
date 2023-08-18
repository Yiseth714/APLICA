<div class="form-group">
    <label for="filtro-decision"><strong>Decisión</strong></label>
    <select class="form-control" id="filtro-decision" name="decision">
        <option value="">Seleccione una Decisión</option>
        @foreach ($decisionList as $item)
            <option value="{{ $item->decision }}"
                {{ isset($_GET['decision']) && $_GET['decision'] == $item->decision ? 'selected' : '' }}>
                {{ $item->decision }}
            </option>
        @endforeach
    </select>
</div>